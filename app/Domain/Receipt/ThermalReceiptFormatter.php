<?php

namespace App\Domain\Receipt;

use App\Interfaces\ReceiptFormatterInterface;
use App\Models\WorkOrder;
use App\Traits\FormatsIndonesianCurrency;

class ThermalReceiptFormatter implements ReceiptFormatterInterface
{
    use FormatsIndonesianCurrency;

    public function getChannelName(): string
    {
        return 'Thermal 58mm';
    }

    public function format(WorkOrder $workOrder): string
    {
        $workOrder->loadMissing(['vehicle.customer', 'mechanic', 'details.item']);

        $lines = [
            'Silmy Garage MOTOR & MOBIL',
            '================================',
            'No Nota : ' . $workOrder->invoice_no,
            'Tanggal : ' . $workOrder->created_at?->format('d/m/Y H:i'),
            'Pelanggan: ' . ($workOrder->vehicle?->customer?->name ?? '-'),
            'Kendaraan: ' . ($workOrder->vehicle?->plate_number ?? '-') . ' (' . strtoupper($workOrder->vehicle?->vehicle_type ?? 'motor') . ')',
            '--------------------------------',
        ];

        foreach ($workOrder->details as $detail) {
            $itemName = $detail->item?->name ?? 'Item';
            $lines[] = $itemName;
            $lines[] = sprintf(
                '  %dx %s = %s',
                $detail->qty,
                $this->formatRupiah($detail->price),
                $this->formatRupiah($detail->subtotal)
            );
        }

        $lines[] = '--------------------------------';
        $lines[] = 'TOTAL   : ' . $this->formatRupiah($workOrder->total_price);
        $lines[] = 'STATUS  : ' . ($workOrder->is_paid ? 'LUNAS' : 'BELUM LUNAS');

        if ($workOrder->odometer && $workOrder->vehicle) {
            $schedule = $workOrder->vehicle->toServiceSchedule((int) $workOrder->odometer);
            $lines[] = 'KM Masuk: ' . $this->formatNumberId($workOrder->odometer) . ' KM';
            $lines[] = 'Servis Berikutnya: ' . $this->formatNumberId($schedule->calculateNextServiceKm()) . ' KM';
        }

        $lines[] = '================================';
        $lines[] = 'Terima kasih atas kunjungan Anda';

        return implode("\n", $lines);
    }
}
