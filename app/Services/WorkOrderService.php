<?php

namespace App\Services;

use App\Domain\Billing\AbstractChargeItem;
use App\Domain\Billing\ServiceLaborCharge;
use App\Domain\Billing\SparepartCharge;
use App\Domain\Receipt\ThermalReceiptFormatter;
use App\Domain\Receipt\WhatsAppReceiptFormatter;
use App\Exceptions\InvalidWorkOrderStateException;
use App\Interfaces\ReceiptFormatterInterface;
use App\Models\Item;
use App\Models\WorkOrder;
use App\Support\InvoiceNumberGenerator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class WorkOrderService
{
    public function __construct(
        private readonly ThermalReceiptFormatter $thermalFormatter = new ThermalReceiptFormatter(),
        private readonly WhatsAppReceiptFormatter $whatsAppFormatter = new WhatsAppReceiptFormatter()
    ) {
    }

    /**
     * @param  array{customer_id:int, vehicle_id:int, odometer?:int|null, complaint?:string|null, items:array<int, array{item_id:int, qty:int}>}  $validated
     */
    public function createWorkOrder(array $validated, int $mechanicId): WorkOrder
    {
        $vehicleBelongsToCustomer = DB::table('vehicles')
            ->where('id', $validated['vehicle_id'])
            ->where('customer_id', $validated['customer_id'])
            ->exists();

        if (! $vehicleBelongsToCustomer) {
            throw ValidationException::withMessages([
                'vehicle_id' => 'Kendaraan tidak terdaftar atas nama pelanggan yang dipilih.',
            ]);
        }

        return DB::transaction(function () use ($validated, $mechanicId): WorkOrder {
            $workOrder = WorkOrder::create([
                'invoice_no' => InvoiceNumberGenerator::generate(),
                'vehicle_id' => $validated['vehicle_id'],
                'mechanic_id' => $mechanicId,
                'odometer' => $validated['odometer'] ?? null,
                'complaint' => $validated['complaint'] ?? null,
                'status' => 'antre',
                'total_price' => 0,
            ]);

            $total = 0;

            foreach ($validated['items'] as $line) {
                $item = Item::query()->lockForUpdate()->find($line['item_id']);

                if (! $item) {
                    throw ValidationException::withMessages([
                        'items' => 'Item tidak ditemukan. Muat ulang halaman dan coba lagi.',
                    ]);
                }

                $chargeItem = $this->mapItemToChargeObject($item, (int) $line['qty']);
                $chargeItem->validateAvailability();

                $subtotal = $chargeItem->calculateSubtotal();

                $workOrder->details()->create([
                    'item_id' => $chargeItem->getItemId(),
                    'qty' => $chargeItem->getQuantity(),
                    'price' => $chargeItem->getUnitPrice(),
                    'subtotal' => $subtotal,
                ]);

                $total += $subtotal;

                if ($chargeItem->requiresStockDeduction()) {
                    $item->decrement('stock', $chargeItem->getQuantity());
                }
            }

            $workOrder->update(['total_price' => $total]);

            return $workOrder;
        });
    }

    public function updateStatus(WorkOrder $workOrder, string $newStatus): WorkOrder
    {
        if ($workOrder->status === 'selesai' && $newStatus !== 'selesai') {
            throw new InvalidWorkOrderStateException(
                'Servis yang sudah selesai tidak dapat dikembalikan ke status sebelumnya.'
            );
        }

        $workOrder->update(['status' => $newStatus]);

        return $workOrder;
    }

    public function updatePaymentStatus(WorkOrder $workOrder, bool $isPaid): WorkOrder
    {
        $workOrder->update(['is_paid' => $isPaid]);

        return $workOrder;
    }

    public function formatReceipt(WorkOrder $workOrder, ReceiptFormatterInterface $formatter): string
    {
        return $formatter->format($workOrder);
    }

    public function getThermalReceiptText(WorkOrder $workOrder): string
    {
        return $this->formatReceipt($workOrder, $this->thermalFormatter);
    }

    public function getWhatsAppShareUrl(WorkOrder $workOrder): ?string
    {
        return $this->whatsAppFormatter->buildWhatsAppUrl($workOrder);
    }

    public function mapItemToChargeObject(Item $item, int $quantity): AbstractChargeItem
    {
        if ($item->isPart()) {
            return new SparepartCharge(
                itemId: (int) $item->id,
                name: (string) $item->name,
                unitPrice: (int) $item->sell_price,
                quantity: $quantity,
                buyPrice: (int) ($item->buy_price ?? 0),
                availableStock: (int) ($item->stock ?? 0)
            );
        }

        return new ServiceLaborCharge(
            itemId: (int) $item->id,
            name: (string) $item->name,
            unitPrice: (int) $item->sell_price,
            quantity: $quantity
        );
    }
}
