<?php

namespace App\Http\Controllers;

use App\Models\ServiceType;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class ServiceTypeController extends Controller
{
    public function index()
    {
        $serviceTypes = ServiceType::latest()->paginate(10);
        return view('service_types.index', compact('serviceTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:service_types,name',
            'base_price' => 'required|integer|min:0',
            'estimated_minutes' => 'required|integer|min:5',
        ]);

        ServiceType::create($validated);
        return redirect()->route('service-types.index')->with('success', 'Jenis layanan berhasil ditambahkan.');
    }

    public function update(Request $request, ServiceType $serviceType)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:service_types,name,' . $serviceType->id,
            'base_price' => 'required|integer|min:0',
            'estimated_minutes' => 'required|integer|min:5',
        ]);

        $serviceType->update($validated);
        return redirect()->route('service-types.index')->with('success', 'Jenis layanan berhasil diperbarui.');
    }

    public function destroy(ServiceType $serviceType)
    {
        if ($serviceType->serviceOrders()->exists()) {
            return redirect()->route('service-types.index')->with('error', "Jenis layanan {$serviceType->name} tidak dapat dihapus karena sudah dipakai pada tiket servis.");
        }

        try {
            $serviceType->delete();
            return redirect()->route('service-types.index')->with('success', 'Jenis layanan berhasil dihapus.');
        } catch (QueryException $e) {
            return redirect()->route('service-types.index')->with('error', 'Jenis layanan tidak dapat dihapus karena sudah dipakai pada tiket servis.');
        }
    }
}