<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $category = (string) $request->query('category', 'all');

        $items = Item::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->when(in_array($category, ['part', 'service'], true), function ($query) use ($category) {
                $query->where('category', $category);
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('items.index', compact('items', 'search', 'category'));
    }

    public function create(): View
    {
        return view('items.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->normalizeCode($request);
        $validated = $request->validate([
            'code' => ['nullable', 'string', 'max:30', 'unique:items,code'],
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in(['part', 'service'])],
            'buy_price' => ['nullable', 'integer', 'min:0', 'max:999999999999'],
            'sell_price' => ['required', 'integer', 'min:0', 'max:999999999999'],
            'stock' => ['nullable', 'integer', 'min:0', 'max:4294967295'],
        ], [
            'code.unique' => 'Kode barang sudah terdaftar.',
            'name.required' => 'Nama barang atau jasa wajib diisi.',
            'sell_price.required' => 'Harga jual wajib diisi.',
        ]);

        if ($validated['category'] === 'service') {
            $validated['buy_price'] = 0;
            $validated['stock'] = 0;
        } else {
            $validated['buy_price'] = (int) ($validated['buy_price'] ?? 0);
            $validated['stock'] = (int) ($validated['stock'] ?? 0);
        }

        Item::create($validated);

        return redirect()
            ->route('items.index')
            ->with('success', 'Data sparepart/jasa berhasil ditambahkan.');
    }

    public function edit(Item $item): View
    {
        return view('items.edit', compact('item'));
    }

    public function update(Request $request, Item $item): RedirectResponse
    {
        $this->normalizeCode($request);
        $validated = $request->validate([
            'code' => ['nullable', 'string', 'max:30', Rule::unique('items', 'code')->ignore($item->id)],
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in(['part', 'service'])],
            'buy_price' => ['nullable', 'integer', 'min:0', 'max:999999999999'],
            'sell_price' => ['required', 'integer', 'min:0', 'max:999999999999'],
            'stock' => ['nullable', 'integer', 'min:0', 'max:4294967295'],
        ], [
            'code.unique' => 'Kode barang sudah dipakai item lain.',
            'name.required' => 'Nama barang atau jasa wajib diisi.',
            'sell_price.required' => 'Harga jual wajib diisi.',
        ]);

        if ($validated['category'] === 'service') {
            $validated['buy_price'] = 0;
            $validated['stock'] = 0;
        } else {
            $validated['buy_price'] = (int) ($validated['buy_price'] ?? 0);
            $validated['stock'] = (int) ($validated['stock'] ?? 0);
        }

        $item->update($validated);

        return redirect()
            ->route('items.index')
            ->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(Item $item): RedirectResponse
    {
        if ($item->workOrderDetails()->exists()) {
            return redirect()
                ->route('items.index')
                ->with('error', 'Item tidak bisa dihapus karena sudah pernah dipakai pada nota servis.');
        }

        $item->delete();

        return redirect()
            ->route('items.index')
            ->with('success', 'Data berhasil dihapus.');
    }

    private function normalizeCode(Request $request): void
    {
        $code = $request->input('code');

        if (is_string($code) && trim($code) !== '') {
            $request->merge(['code' => strtoupper(trim($code))]);
        }
    }
}
