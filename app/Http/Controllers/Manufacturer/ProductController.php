<?php

namespace App\Http\Controllers\Manufacturer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $products = Product::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        $totalProducts = Product::where('user_id', $user->id)->count();
        $activeProducts = Product::where('user_id', $user->id)->where('status', 'active')->count();
        $prescriptionProducts = Product::where('user_id', $user->id)->where('classification', 'Prescription (Rx)')->count();
        $otcProducts = Product::where('user_id', $user->id)->where('classification', 'Over The Counter (OTC)')->count();

        return view('manufacturer.products.index', compact('products', 'totalProducts', 'activeProducts', 'prescriptionProducts', 'otcProducts'));
    }

    public function create()
    {
        $user = Auth::user()->load('manufacturerProfile');
        $defaultManufacturer = $user->manufacturerProfile->company_name ?? $user->name;

        return view('manufacturer.products.create', compact('defaultManufacturer'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_name' => ['required', 'string', 'max:255'],
            'generic_name' => ['required', 'string', 'max:255'],
            'brand_name' => ['nullable', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'dosage_form' => ['required', 'string', 'max:100'],
            'strength' => ['required', 'string', 'max:100'],
            'composition' => ['nullable', 'string'],
            'unit_of_measurement' => ['required', 'string', 'max:50'],
            'classification' => ['required', 'in:Prescription (Rx),Over The Counter (OTC),Controlled Substance'],
            'storage_conditions' => ['nullable', 'string', 'max:255'],
            'shelf_life' => ['nullable', 'string', 'max:100'],
            'manufacturer_name' => ['nullable', 'string', 'max:255'],
            'regulatory_approval_number' => ['nullable', 'string', 'max:255'],
            'registration_number' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'packaging_type' => ['nullable', 'string', 'max:100'],
            'product_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:2048'],
            'status' => ['required', 'in:active,inactive,discontinued,under_review'],
        ]);

        $imagePath = null;
        if ($request->hasFile('product_image')) {
            $imagePath = $request->file('product_image')->store('product_images', 'public');
        }

        $user = Auth::user()->load('manufacturerProfile');
        $mfgName = $validated['manufacturer_name'] ?? ($user->manufacturerProfile->company_name ?? $user->name);

        Product::create([
            'user_id' => $user->id,
            'product_name' => $validated['product_name'],
            'generic_name' => $validated['generic_name'],
            'brand_name' => $validated['brand_name'] ?? null,
            'category' => $validated['category'],
            'dosage_form' => $validated['dosage_form'],
            'strength' => $validated['strength'],
            'composition' => $validated['composition'] ?? null,
            'unit_of_measurement' => $validated['unit_of_measurement'],
            'classification' => $validated['classification'],
            'storage_conditions' => $validated['storage_conditions'] ?? null,
            'shelf_life' => $validated['shelf_life'] ?? null,
            'manufacturer_name' => $mfgName,
            'regulatory_approval_number' => $validated['regulatory_approval_number'] ?? null,
            'registration_number' => $validated['registration_number'] ?? null,
            'description' => $validated['description'] ?? null,
            'packaging_type' => $validated['packaging_type'] ?? null,
            'product_image' => $imagePath,
            'status' => $validated['status'],
        ]);

        return redirect()->route('manufacturer.products.index')->with('success_message', 'Product / Medicine "' . $validated['product_name'] . '" added successfully to manufacturing registry.');
    }

    public function show($id)
    {
        $product = Product::where('user_id', Auth::id())->findOrFail($id);

        return view('manufacturer.products.show', compact('product'));
    }

    public function edit($id)
    {
        $product = Product::where('user_id', Auth::id())->findOrFail($id);

        return view('manufacturer.products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::where('user_id', Auth::id())->findOrFail($id);

        $validated = $request->validate([
            'product_name' => ['required', 'string', 'max:255'],
            'generic_name' => ['required', 'string', 'max:255'],
            'brand_name' => ['nullable', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'dosage_form' => ['required', 'string', 'max:100'],
            'strength' => ['required', 'string', 'max:100'],
            'composition' => ['nullable', 'string'],
            'unit_of_measurement' => ['required', 'string', 'max:50'],
            'classification' => ['required', 'in:Prescription (Rx),Over The Counter (OTC),Controlled Substance'],
            'storage_conditions' => ['nullable', 'string', 'max:255'],
            'shelf_life' => ['nullable', 'string', 'max:100'],
            'manufacturer_name' => ['nullable', 'string', 'max:255'],
            'regulatory_approval_number' => ['nullable', 'string', 'max:255'],
            'registration_number' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'packaging_type' => ['nullable', 'string', 'max:100'],
            'product_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:2048'],
            'status' => ['required', 'in:active,inactive,discontinued,under_review'],
        ]);

        $data = $validated;

        if ($request->hasFile('product_image')) {
            $data['product_image'] = $request->file('product_image')->store('product_images', 'public');
        }

        $product->update($data);

        return redirect()->route('manufacturer.products.index')->with('success_message', 'Product "' . $product->product_name . '" updated successfully.');
    }

    public function destroy($id)
    {
        $product = Product::where('user_id', Auth::id())->findOrFail($id);
        $name = $product->product_name;
        $product->delete();

        return redirect()->route('manufacturer.products.index')->with('info_message', 'Product "' . $name . '" removed from catalog.');
    }
}
