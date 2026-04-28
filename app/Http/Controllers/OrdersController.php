<?php

namespace App\Http\Controllers;

use App\Models\Orders;
use App\Models\OrderDetail;
use App\Models\Employees;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrdersController extends Controller
{
    public function index() {
        return view('orders.index', [
            'orders' => Orders::with('employee')->latest()->get(),
            'services' => Service::all(),
            'employees' => Employees::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'service_id'    => 'required|exists:salon_service,id',
            'employee_id'   => 'required|exists:salon_employee,id', // Added validation
            'order_date'    => 'required|date',
        ]);

        $service = Service::findOrFail($request->service_id);

        DB::transaction(function () use ($request, $service) {
            
            // 1. Create the main Order entry
            $order = Orders::create([
                'customer_name' => $request->customer_name,
                'employee_id'   => $request->employee_id, // Save the assigned employee
                'service_name'  => $service->service_name,
                'price'         => $service->price,
                'order_date'    => $request->order_date,
                'status'        => 'Paid',
            ]);

            // 2. Create the Order Detail (Receipt)
            OrderDetail::create([
                'order_id'     => $order->id,
                'service_name' => $service->service_name,
                'price'        => $service->price,
                'duration'     => $service->duration, 
            ]);
        });

        return redirect()->route('orders.index')->with('success', 'Order processed successfully!');
    }

    /**
     * Update the order details (For your Edit Modal)
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'order_date'    => 'required|date',
            'status'        => 'required|string',
        ]);

        $order = Orders::findOrFail($id);
        $order->update($request->only(['customer_name', 'order_date', 'status']));

        return redirect()->route('orders.index')->with('success', 'Order updated successfully!');
    }

    public function destroy($id)
    {
        $order = Orders::findOrFail($id);
        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Order deleted.');
    }
}