<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $customers = Customer::query()
            ->with('vehicles')
            ->withCount(['vehicles', 'workOrders'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhereHas('vehicles', function ($vehicles) use ($search) {
                        $vehicles->where('plate_number', 'like', "%{$search}%");
                    });
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('customers.index', compact('customers', 'search'));
    }

    public function create(): View
    {
        return view('customers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->normalizeVehiclePlate($request);
        $validated = $request->validate($this->rules());
        $customer = Customer::create(collect($validated)->except('vehicle')->all());

        if ($this->hasVehicle($validated)) {
            $vehicleData = $validated['vehicle'];
            $vehicleData['vehicle_type'] = $vehicleData['vehicle_type'] ?? 'motor';
            $customer->vehicles()->create($vehicleData);
        }

        return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function edit(Customer $customer): View
    {
        $customer->load('vehicles')->loadCount('workOrders');

        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $this->normalizeVehiclePlate($request);
        $validated = $request->validate($this->rules());
        $customer->update(collect($validated)->except('vehicle')->all());

        if ($this->hasVehicle($validated)) {
            $vehicleData = $validated['vehicle'];
            $vehicleData['vehicle_type'] = $vehicleData['vehicle_type'] ?? 'motor';
            $customer->vehicles()->create($vehicleData);
        }

        return redirect()->route('customers.edit', $customer)->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        if ($customer->workOrders()->exists()) {
            return redirect()->route('customers.index')
                ->with('error', 'Pelanggan tidak dapat dihapus karena sudah memiliki riwayat servis.');
        }

        $customer->vehicles()->delete();
        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:2000'],
            'vehicle.vehicle_type' => ['nullable', Rule::in(['motor', 'mobil'])],
            'vehicle.plate_number' => [
                'nullable',
                'required_with:vehicle.brand,vehicle.model',
                'string',
                'max:20',
                Rule::unique('vehicles', 'plate_number'),
            ],
            'vehicle.brand' => ['nullable', 'required_with:vehicle.plate_number', 'string', 'max:100'],
            'vehicle.model' => ['nullable', 'required_with:vehicle.plate_number', 'string', 'max:100'],
        ];
    }

    private function hasVehicle(array $validated): bool
    {
        return ! empty($validated['vehicle']['plate_number'] ?? null);
    }

    private function normalizeVehiclePlate(Request $request): void
    {
        $plateNumber = $request->input('vehicle.plate_number');

        if (is_string($plateNumber) && trim($plateNumber) !== '') {
            $request->merge([
                'vehicle' => array_merge((array) $request->input('vehicle', []), [
                    'plate_number' => strtoupper(trim($plateNumber)),
                ]),
            ]);
        }
    }
}
