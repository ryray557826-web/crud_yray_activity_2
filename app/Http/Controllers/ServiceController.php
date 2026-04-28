<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Display the list of services (The Catalog).
     */
    public function index()
    {
        $services = Service::all();
        return view('services.index', compact('services'));
    }

    /**
     * Show form to add a new service to the salon.
     */
    public function create()
    {
        return view('services.create');
    }

    /**
     * Store a new service (e.g., adding "Manicure" to your list).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_name' => 'required|string|max:255',
            'price'        => 'required|numeric',
            'duration'     => 'required|integer', // Minutes
        ]);

        Service::create($validated);

        return redirect()->route('services.index')->with('success', 'New service added!');
    }

    /**
     * Delete a service from the catalog.
     */
    public function destroy($id)
    {
        $service = Service::findOrFail($id);
        $service->delete();

        return redirect()->route('services.index')->with('success', 'Service removed.');
    }
}