<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\tbl_products;
use App\Http\Requests\ProductStoreRequest;
use App\Http\Requests\ProductUpdateRequest;
use Illuminate\Http\Request;

class AdminProductController extends Controller
{
    public function index(Request $request)
    {
        $query = tbl_products::query();

        if ($request->ajax()) {
            if ($request->search) {
                $query->where('name', 'like', "%{$request->search}%")
                      ->orWhere('sku', 'like', "%{$request->search}%");
            }

            return view('admin.products.table', [
                'products' => $query->latest()->get()
            ]);
        }

        return view('admin.products.index', [
            'products' => $query->paginate(10)
        ]);
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(ProductStoreRequest $request)
    {
        tbl_products::create($request->validated());
        return redirect()->route('admin.products.index')->with('success', 'Product added.');
    }

    public function show(tbl_products $product)
    {
        return view('admin.products.show', compact('product'));
    }

    public function edit(tbl_products $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(ProductUpdateRequest $request, tbl_products $product)
    {
        $product->update($request->validated());
        return redirect()->route('admin.products.index')->with('success', 'Product updated.');
    }

    public function destroy(tbl_products $product)
    {
        $product->delete();
        return back()->with('success', 'Product deleted.');
    }

    public function toggle($id)
    {
        $product = tbl_products::findOrFail($id);
        $product->update([
            'is_active' => !$product->is_active
        ]);

        return back()->with('success', 'Product status toggled.');
    }
}
