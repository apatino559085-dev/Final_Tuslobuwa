<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        
        $customers = Customer::when($search, function ($query) use ($search) {
            $query->where('customer_name', 'like', "%{$search}%");
            
            // Search other columns only if they exist
            if (\Illuminate\Support\Facades\Schema::hasColumn('customers', 'customer_code')) {
                $query->orWhere('customer_code', 'like', "%{$search}%");
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn('customers', 'contact_number')) {
                $query->orWhere('contact_number', 'like', "%{$search}%");
            }
        })->latest()->paginate(5);

        // Calculate stats safely
        $stats = [
            'total' => Customer::count(),
            'daily_visits' => 0,
            'loyal_members' => 0
        ];

        try {
            if (\Illuminate\Support\Facades\Schema::hasColumn('customers', 'last_visit')) {
                $stats['daily_visits'] = Customer::whereDate('last_visit', now()->toDateString())->count();
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn('customers', 'visit_count')) {
                $stats['loyal_members'] = Customer::where('visit_count', '>=', 5)->count();
            }
        } catch (\Exception $e) { }

        return view('customers.index', compact('customers', 'search', 'stats'));
    }

    public function show(Customer $customer)
    {
        $orders = $customer->orders()->latest()->paginate(5);
        return view('customers.show', compact('customer', 'orders'));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'contact_number' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
        ]);

        $customer->update($request->all());

        return redirect()->route('admin.customers.index')->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('admin.customers.index')->with('success', 'Customer deleted successfully.');
    }

    public function report()
    {
        $todayCustomers = Customer::whereDate('created_at', now()->toDateString())->get();
        $todayVisits = Customer::whereDate('last_visit', now()->toDateString())->get();
        
        return view('customers.report', compact('todayCustomers', 'todayVisits'));
    }
}
