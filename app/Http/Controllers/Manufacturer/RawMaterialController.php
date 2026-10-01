<?php

namespace App\Http\Controllers\Manufacturer;

use App\Http\Controllers\Controller;
use App\Models\RawMaterial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RawMaterialController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $materials = RawMaterial::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $stats = [
            'total'     => RawMaterial::where('user_id', $user->id)->count(),
            'available' => RawMaterial::where('user_id', $user->id)->where('status', 'available')->count(),
            'blocked'   => RawMaterial::where('user_id', $user->id)->where('status', 'blocked')->count(),
            'near_expiry' => RawMaterial::where('user_id', $user->id)
                                ->whereDate('expiry_date', '>=', now())
                                ->whereDate('expiry_date', '<=', now()->addDays(90))
                                ->count(),
            'expired'   => RawMaterial::where('user_id', $user->id)
                                ->whereDate('expiry_date', '<', now())
                                ->count(),
            'pending_qa' => RawMaterial::where('user_id', $user->id)->where('quality_status', 'pending_qa')->count(),
        ];

        return view('manufacturer.rawmaterials.index', compact('materials', 'stats'));
    }

    public function create()
    {
        return view('manufacturer.rawmaterials.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'material_name'     => ['required', 'string', 'max:255'],
            'material_code'     => ['nullable', 'string', 'max:100'],
            'category'          => ['required', 'string', 'max:100'],
            'supplier_name'     => ['required', 'string', 'max:255'],
            'supplier_contact'  => ['nullable', 'string', 'max:50'],
            'supplier_email'    => ['nullable', 'email', 'max:255'],
            'country_of_origin' => ['nullable', 'string', 'max:100'],
            'lot_number'        => ['required', 'string', 'max:100'],
            'invoice_number'    => ['nullable', 'string', 'max:100'],
            'received_date'     => ['required', 'date'],
            'expiry_date'       => ['required', 'date', 'after:received_date'],
            'manufacture_date'  => ['nullable', 'date', 'before_or_equal:received_date'],
            'quantity_received' => ['required', 'numeric', 'min:0.001'],
            'unit'              => ['required', 'string', 'max:20'],
            'storage_location'  => ['nullable', 'string', 'max:255'],
            'storage_conditions'=> ['nullable', 'string', 'max:255'],
            'quality_status'    => ['required', 'in:approved,pending_qa,under_test,rejected,quarantined'],
            'status'            => ['required', 'in:available,in_use,depleted,blocked,expired'],
            'defect_remarks'    => ['nullable', 'string'],
            'coa_document'      => ['nullable', 'file', 'mimes:pdf,jpeg,png,jpg', 'max:5120'],
            'notes'             => ['nullable', 'string'],
        ]);

        $coa_path = null;
        if ($request->hasFile('coa_document')) {
            $coa_path = $request->file('coa_document')->store('coa_documents', 'public');
        }

        RawMaterial::create([
            'user_id'           => Auth::id(),
            'material_name'     => $validated['material_name'],
            'material_code'     => $validated['material_code'] ?? null,
            'category'          => $validated['category'],
            'supplier_name'     => $validated['supplier_name'],
            'supplier_contact'  => $validated['supplier_contact'] ?? null,
            'supplier_email'    => $validated['supplier_email'] ?? null,
            'country_of_origin' => $validated['country_of_origin'] ?? null,
            'lot_number'        => $validated['lot_number'],
            'invoice_number'    => $validated['invoice_number'] ?? null,
            'received_date'     => $validated['received_date'],
            'expiry_date'       => $validated['expiry_date'],
            'manufacture_date'  => $validated['manufacture_date'] ?? null,
            'quantity_received' => $validated['quantity_received'],
            'quantity_available'=> $validated['quantity_received'],
            'quantity_consumed' => 0,
            'unit'              => $validated['unit'],
            'storage_location'  => $validated['storage_location'] ?? null,
            'storage_conditions'=> $validated['storage_conditions'] ?? null,
            'quality_status'    => $validated['quality_status'],
            'status'            => $validated['status'],
            'defect_remarks'    => $validated['defect_remarks'] ?? null,
            'coa_document'      => $coa_path,
            'notes'             => $validated['notes'] ?? null,
        ]);

        return redirect()->route('manufacturer.rawmaterials.index')
            ->with('success_message', 'Raw material "' . $validated['material_name'] . '" (Lot: ' . $validated['lot_number'] . ') added to inventory.');
    }

    public function show($id)
    {
        $material = RawMaterial::where('user_id', Auth::id())->findOrFail($id);
        return view('manufacturer.rawmaterials.show', compact('material'));
    }

    public function edit($id)
    {
        $material = RawMaterial::where('user_id', Auth::id())->findOrFail($id);
        return view('manufacturer.rawmaterials.edit', compact('material'));
    }

    public function update(Request $request, $id)
    {
        $material = RawMaterial::where('user_id', Auth::id())->findOrFail($id);

        $validated = $request->validate([
            'material_name'     => ['required', 'string', 'max:255'],
            'material_code'     => ['nullable', 'string', 'max:100'],
            'category'          => ['required', 'string', 'max:100'],
            'supplier_name'     => ['required', 'string', 'max:255'],
            'supplier_contact'  => ['nullable', 'string', 'max:50'],
            'supplier_email'    => ['nullable', 'email', 'max:255'],
            'country_of_origin' => ['nullable', 'string', 'max:100'],
            'lot_number'        => ['required', 'string', 'max:100'],
            'invoice_number'    => ['nullable', 'string', 'max:100'],
            'received_date'     => ['required', 'date'],
            'expiry_date'       => ['required', 'date'],
            'manufacture_date'  => ['nullable', 'date'],
            'quantity_received' => ['required', 'numeric', 'min:0'],
            'quantity_available'=> ['required', 'numeric', 'min:0'],
            'quantity_consumed' => ['required', 'numeric', 'min:0'],
            'unit'              => ['required', 'string', 'max:20'],
            'storage_location'  => ['nullable', 'string', 'max:255'],
            'storage_conditions'=> ['nullable', 'string', 'max:255'],
            'quality_status'    => ['required', 'in:approved,pending_qa,under_test,rejected,quarantined'],
            'status'            => ['required', 'in:available,in_use,depleted,blocked,expired'],
            'defect_remarks'    => ['nullable', 'string'],
            'coa_document'      => ['nullable', 'file', 'mimes:pdf,jpeg,png,jpg', 'max:5120'],
            'notes'             => ['nullable', 'string'],
        ]);

        $data = $validated;

        if ($request->hasFile('coa_document')) {
            $data['coa_document'] = $request->file('coa_document')->store('coa_documents', 'public');
        } else {
            unset($data['coa_document']);
        }

        $material->update($data);

        return redirect()->route('manufacturer.rawmaterials.index')
            ->with('success_message', 'Raw material "' . $material->material_name . '" updated successfully.');
    }

    public function destroy($id)
    {
        $material = RawMaterial::where('user_id', Auth::id())->findOrFail($id);
        $name = $material->material_name;
        $material->delete();

        return redirect()->route('manufacturer.rawmaterials.index')
            ->with('info_message', 'Raw material "' . $name . '" removed from inventory.');
    }

    public function block($id)
    {
        $material = RawMaterial::where('user_id', Auth::id())->findOrFail($id);
        $material->update([
            'status'         => 'blocked',
            'quality_status' => 'rejected',
        ]);

        return back()->with('info_message', 'Material "' . $material->material_name . '" (Lot: ' . $material->lot_number . ') has been BLOCKED due to quality failure.');
    }

    public function unblock($id)
    {
        $material = RawMaterial::where('user_id', Auth::id())->findOrFail($id);
        $material->update([
            'status'         => 'available',
            'quality_status' => 'approved',
            'defect_remarks' => null,
        ]);

        return back()->with('success_message', 'Material "' . $material->material_name . '" has been UNBLOCKED and re-approved.');
    }

    public function consume(Request $request, $id)
    {
        $material = RawMaterial::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'consume_qty' => ['required', 'numeric', 'min:0.001', 'max:' . $material->quantity_available],
        ]);

        $qty = $request->consume_qty;

        $material->update([
            'quantity_consumed' => $material->quantity_consumed + $qty,
            'quantity_available'=> $material->quantity_available - $qty,
            'status'            => ($material->quantity_available - $qty) <= 0 ? 'depleted' : $material->status,
        ]);

        return back()->with('success_message', number_format($qty, 3) . ' ' . $material->unit . ' of "' . $material->material_name . '" recorded as consumed.');
    }
}
