<?php

namespace App\Http\Controllers;

use App\Exceptions\InsufficientStockException;
use App\Exceptions\InvalidWorkOrderStateException;
use App\Models\Customer;
use App\Models\Item;
use App\Models\WorkOrder;
use App\Services\WorkOrderService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class WorkOrderController extends Controller
{
    public function __construct(
        private readonly WorkOrderService $workOrderService
    ) {
    }

    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');
        $search = trim((string) $request->query('search', ''));

        $workOrders = WorkOrder::query()
            ->with(['vehicle.customer', 'mechanic'])
            ->when(in_array($status, ['antre', 'proses', 'selesai'], true), function (Builder $query) use ($status) {
                $query->where('status', $status);
            })
            ->when($search !== '', function (Builder $query) use ($search) {
                $query->where(function (Builder $subQuery) use ($search) {
                    $subQuery->where('invoice_no', 'like', "%{$search}%")
                        ->orWhereHas('vehicle', function (Builder $vehicles) use ($search) {
                            $vehicles->where('plate_number', 'like', "%{$search}%")
                                ->orWhereHas('customer', function (Builder $customers) use ($search) {
                                    $customers->where('name', 'like', "%{$search}%");
                                });
                        });
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('work-orders.index', compact('workOrders', 'status', 'search'));
    }

    public function create(): View
    {
        $customers = Customer::with('vehicles')->orderBy('name')->get();
        $items = Item::orderBy('category')->orderBy('name')->get();
        $hasVehicles = $customers->contains(fn (Customer $customer) => $customer->vehicles->isNotEmpty());

        return view('work-orders.create', compact('customers', 'items', 'hasVehicles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $rawItems = $request->input('items', []);
        if (is_array($rawItems)) {
            $request->merge([
                'items' => collect($rawItems)
                    ->filter(fn ($row) => is_array($row) && filled($row['item_id'] ?? null))
                    ->values()
                    ->all(),
            ]);
        }

        $validated = $request->validate([
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
            'vehicle_id' => ['required', 'integer', 'exists:vehicles,id'],
            'odometer' => ['nullable', 'integer', 'min:0', 'max:4294967295'],
            'complaint' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1', 'max:100'],
            'items.*.item_id' => ['required', 'integer', 'distinct', 'exists:items,id'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:10000'],
        ]);

        try {
            $workOrder = $this->workOrderService->createWorkOrder($validated, (int) $request->user()->id);
        } catch (InsufficientStockException $exception) {
            throw ValidationException::withMessages([
                'items' => $exception->getMessage(),
            ]);
        }

        return redirect()->route('work-orders.show', $workOrder)
            ->with('success', 'Nota servis berhasil dibuat dan stok sparepart sudah diperbarui.');
    }

    public function show(WorkOrder $workOrder): View
    {
        $workOrder->load(['vehicle.customer', 'mechanic', 'details.item']);

        $serviceSchedule = $workOrder->vehicle?->toServiceSchedule((int) ($workOrder->odometer ?? 0));
        $whatsAppUrl = $this->workOrderService->getWhatsAppShareUrl($workOrder);

        return view('work-orders.show', compact('workOrder', 'serviceSchedule', 'whatsAppUrl'));
    }

    public function receipt(WorkOrder $workOrder): View
    {
        $workOrder->load(['vehicle.customer', 'mechanic', 'details.item']);
        $thermalText = $this->workOrderService->getThermalReceiptText($workOrder);

        return view('work-orders.receipt', compact('workOrder', 'thermalText'));
    }

    public function updateStatus(Request $request, WorkOrder $workOrder): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['antre', 'proses', 'selesai'])],
        ]);

        try {
            $this->workOrderService->updateStatus($workOrder, $validated['status']);
        } catch (InvalidWorkOrderStateException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('success', 'Status servis berhasil diperbarui.');
    }

    public function updatePayment(Request $request, WorkOrder $workOrder): RedirectResponse
    {
        $this->workOrderService->updatePaymentStatus($workOrder, $request->boolean('is_paid'));

        return back()->with('success', 'Status pembayaran berhasil diperbarui.');
    }
}
