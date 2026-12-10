<?php

namespace App\Domain\Receipt;

use App\Interfaces\ReceiptFormatterInterface;
use App\Models\WorkOrder;
use App\Traits\FormatsIndonesianCurrency;

class WhatsAppReceiptFormatter implements ReceiptFormatterInterface
{
    use FormatsIndonesianCurrency;

    public function getChannelName(): string
    {
        return 'WhatsApp';
    }

    public function format(WorkOrder $workOrder): string
    {
        $workOrder->loadMissing(['vehicle.customer', 'details.item']);

        $customerName = $workOrder->vehicle?->customer?->name ?? 'Pelanggan';
        $plate = $workOrder->vehicle?->plate_number ?? '-';
        $vehicleLabel = trim(($workOrder->vehicle?->brand ?? '') . ' ' . ($workOrder->vehicle?->model ?? ''));

        $lines = [
            "*NOTA SERVIS Silmy Garage*",
            "No Nota: *{$workOrder->invoice_no}*",
            "Pelanggan: {$customerName}",
            "Kendaraan: {$plate} ({$vehicleLabel})",
            "Status Pengerjaan: *" . strtoupper($workOrder->status) . "*",
            "",
            "*Rincian Biaya:*",
        ];

        foreach ($workOrder->details as $index => $detail) {
            $no = $index + 1;
            $name = $detail->item?->name ?? 'Item';
            $lines[] = "{$no}. {$name} ({$detail->qty}x) = " . $this->formatRupiah($detail->subtotal);
        }

        $lines[] = "";
        $lines[] = "*Total Tagihan: " . $this->formatRupiah($workOrder->total_price) . "*";
        $lines[] = "Pembayaran: *" . ($workOrder->is_paid ? 'LUNAS' : 'BELUM LUNAS') . "*";

        if ($workOrder->odometer && $workOrder->vehicle) {
            $schedule = $workOrder->vehicle->toServiceSchedule((int) $workOrder->odometer);
            $lines[] = "Rekomendasi Servis Berikutnya: *" . $this->formatNumberId($schedule->calculateNextServiceKm()) . " KM*";
        }

        $lines[] = "";
        $lines[] = "Terima kasih telah mempercayakan kendaraan Anda di Silmy Garage.";

        return implode("\n", $lines);
    }

    public function buildWhatsAppUrl(WorkOrder $workOrder): ?string
    {
        $rawPhone = $workOrder->vehicle?->customer?->phone;
        if (! $rawPhone) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $rawPhone);
        if (! $digits) {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }

        return 'https://wa.me/' . $digits . '?text=' . rawurlencode($this->format($workOrder));
    }
}
