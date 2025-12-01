<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\DepositoType;
use Illuminate\Http\Request;

class DepositoTypeController extends Controller
{
    public function index()
    {
        $depositoTypes = DepositoType::latest()->get();
        return view('depositos.index', compact('depositoTypes'));
    }

    public function create()
    {
        return view('depositos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:deposito_types',
            'yearly_return' => 'required|numeric|min:0|max:1',
            'min_duration_months' => 'required|integer|min:1',
        ]);

        DepositoType::create($validated);

        return redirect()->route('depositos.index')->with('success', 'Deposito Type created successfully.');
    }

    public function edit(DepositoType $depositoType) // Route model binding will work if route parameter matches
    {
        // Note: Route parameter in web.php resource is likely {deposito} or {deposito_type}
        // Let's assume standard resource naming, but we might need to adjust route param name in update/destroy
        return view('depositos.edit', compact('depositoType'));
    }

    public function update(Request $request, $id) // Using ID manually to be safe with resource route naming quirks
    {
        $depositoType = DepositoType::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:deposito_types,name,' . $id,
            'yearly_return' => 'required|numeric|min:0|max:1',
            'min_duration_months' => 'required|integer|min:1',
        ]);

        $depositoType->update($validated);

        return redirect()->route('depositos.index')->with('success', 'Deposito Type updated successfully.');
    }

    public function destroy($id)
    {
        $depositoType = DepositoType::findOrFail($id);
        $depositoType->delete();
        return redirect()->route('depositos.index')->with('success', 'Deposito Type deleted successfully.');
    }
}
