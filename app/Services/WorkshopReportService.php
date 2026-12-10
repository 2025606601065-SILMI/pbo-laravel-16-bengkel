<?php

namespace App\Services;

use App\Domain\Billing\ServiceLaborCharge;
use App\Domain\Billing\SparepartCharge;
use App\Models\WorkOrder;
use App\Models\WorkOrderDetail;
use App\Traits\FormatsIndonesianCurrency;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class WorkshopReportService
{
    use FormatsIndonesianCurrency;

    /**
     * @return array<string, mixed>
     */
    public function generateSummary(string $startDate, string $endDate): array
    {
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();

        $orders = WorkOrder::query()
            ->with(['vehicle.customer', 'details.item'])
            ->whereBetween('created_at', [$start, $end])
            ->latest()
            ->get();

        $paidOrders = $orders->where('is_paid', true);
        $totalRevenue = (int) $paidOrders->sum('total_price');
        $unpaidAmount = (int) $orders->where('is_paid', false)->sum('total_price');

        $totalEstimatedProfit = 0;

        foreach ($paidOrders as $order) {
            foreach ($order->details as $detail) {
                $item = $detail->item;
                if (! $item) {
                    continue;
                }

                $charge = $item->isPart()
                    ? new SparepartCharge(
                        (int) $item->id,
                        (string) $item->name,
                        (int) $detail->price,
                        (int) $detail->qty,
                        (int) ($item->buy_price ?? 0),
                        (int) ($item->stock ?? 0)
                    )
                    : new ServiceLaborCharge(
                        (int) $item->id,
                        (string) $item->name,
                        (int) $detail->price,
                        (int) $detail->qty
                    );

                $totalEstimatedProfit += $charge->calculateProfit();
            }
        }

        $topItems = $this->getTopItems($start, $end);

        return [
            'startDate' => $start->toDateString(),
            'endDate' => $end->toDateString(),
            'orders' => $orders,
            'totalOrders' => $orders->count(),
            'paidOrdersCount' => $paidOrders->count(),
            'unpaidOrdersCount' => $orders->where('is_paid', false)->count(),
            'totalRevenue' => $totalRevenue,
            'unpaidAmount' => $unpaidAmount,
            'totalEstimatedProfit' => $totalEstimatedProfit,
            'topItems' => $topItems,
        ];
    }

    private function getTopItems(Carbon $start, Carbon $end): Collection
    {
        return WorkOrderDetail::query()
            ->selectRaw('item_id, SUM(qty) as total_qty, SUM(subtotal) as total_sales')
            ->whereHas('workOrder', function ($query) use ($start, $end) {
                $query->whereBetween('created_at', [$start, $end]);
            })
            ->with('item')
            ->groupBy('item_id')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();
    }
}
