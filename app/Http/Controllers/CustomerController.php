<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $customers = Customer::when($search, function ($query, $search) {
            return $query->where('name', 'like', "%{$search}%")
                         ->orWhere('phone', 'like', "%{$search}%")
                         ->orWhere('city', 'like', "%{$search}%");
        })->latest()->paginate(10);

        return view('customers.index', compact('customers', 'search'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'phone'   => 'required|numeric|digits_between:10,15|unique:customers,phone',
            'email'   => 'nullable|email|max:100',
            'city'    => 'required|string|max:100',
            'address' => 'required|string',
        ]);

        Customer::create($validated);
        return redirect()->route('customers.index')->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'phone'   => 'required|numeric|digits_between:10,15|unique:customers,phone,' . $customer->id,
            'email'   => 'nullable|email|max:100',
            'city'    => 'required|string|max:100',
            'address' => 'required|string',
        ]);

        $customer->update($validated);
        return redirect()->route('customers.index')->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(Customer $customer)
    {
        if ($customer->serviceOrders()->exists()) {
            return redirect()->route('customers.index')->with('error', "Pelanggan {$customer->name} tidak dapat dihapus karena memiliki riwayat tiket servis.");
        }

        try {
            $customer->delete();
            return redirect()->route('customers.index')->with('success', 'Data pelanggan berhasil dihapus.');
        } catch (QueryException $e) {
            return redirect()->route('customers.index')->with('error', 'Pelanggan tidak dapat dihapus karena memiliki riwayat servis.');
        }
    }
}