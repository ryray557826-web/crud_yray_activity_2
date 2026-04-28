<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    //
    public function index(){
        $equipment = Equipment::all();
        return view('equipment.index', compact('equipment'));
    }
    public function store(Request $request)
    {
        $validated =$request ->validate([
            'equipment_name' => 'required|string|max:255',
            'quantity'       => 'required|integer|min:0',
            'price'          => 'required|numeric|min:0',
        ]);
    }
    public function update(Request $request, $id)
    {
        $equipment = Equipment::findOrFail($id);
        $validated =$request ->validate([
            'equipment_name' => 'required|string|max:255',
            'quantity'       => 'required|integer|min:0',
            'price'          => 'required|numeric|min:0',
        ]);
        $equipment->update($validated);
        return back()->with('success', 'Equipment updated successfully!');
    }
    public function destroy($id)
    {
        $equipment = Equipment::findOrFail($id);
        $equipment->delete();
        return back()->with('success', 'Equipment deleted successfully!');
    }
    public function edit($id)
    {
        $equipment = Equipment::findOrFail($id);
        return view('equipment.edit', compact('equipment'));    
    }
    
}
