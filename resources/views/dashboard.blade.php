<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .bento-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            transition: transform 0.2s, box-shadow 0.2s;
            border: none;
            cursor: pointer;
            text-decoration: none !important;
            display: block;
        }
        
        .bento-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0,0,0,0.1);
        }
        
        /* Matching your color theme */
        .bg-service { border-top: 5px solid #3b82f6; } /* Blue */
        .bg-order { border-top: 5px solid #22c55e; }   /* Green */
        .bg-pay { border-top: 5px solid #eab308; }     /* Yellow */
        .bg-emp { border-top: 5px solid #a855f7; }     /* Purple */
    </style>        
    
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Salon Command Center') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="row g-4">
                
                <div class="col-md-4">
                    <div class="bento-card bg-service p-4 text-center h-100">
                        <div class="fs-1 mb-2">✂️</div>
                        <h4 class="fw-bold text-dark">Service Menu</h4>
                        <p class="text-muted small">Update varieties, prices, and duration.</p>
                        <a href="{{ route('services.index') }}" class="btn btn-primary w-100 text-white mt-auto">Manage Services</a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="bento-card bg-order p-4 text-center h-100">
                        <div class="fs-1 mb-2">📋</div>
                        <h4 class="fw-bold text-dark">Orders</h4>
                        <p class="text-muted small">Track current bookings and create sales.</p>
                        <a href="{{ route('orders.index') }}" class="btn btn-success w-100 text-white mt-auto">Manage Orders</a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="bento-card bg-pay p-4 text-center h-100">
                        <div class="fs-1 mb-2">💰</div>
                        <h4 class="fw-bold text-dark">Payments</h4>
                        <p class="text-muted small">View transaction history and total revenue.</p>
                        <a href="{{ route('payments.index') }}" class="btn btn-warning w-100 text-white mt-auto">View Payments</a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="bento-card bg-emp p-4 text-center h-100">
                        <div class="fs-1 mb-2">👥</div>
                        <h4 class="fw-bold text-dark">Staff</h4>
                        <p class="text-muted small">Manage stylists and assignments.</p>
                        <a href="{{ route('employees.index') }}" class="btn btn-purple w-100 text-white mt-auto" style="background-color: #a855f7;">Manage Employees</a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>