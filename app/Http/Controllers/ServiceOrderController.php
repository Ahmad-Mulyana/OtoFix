<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Mechanic;
use App\Models\ServiceOrder;
use App\Models\ServiceType;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ServiceOrderController extends Controller
{
    private const STATUSES = ['antri', 'dikerjakan', 'selesai', 'diambil'];

    public function index(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('status');

        $serviceOrders = ServiceOrder::with(['customer', 'mechanic', 'serviceType', 'user'])
            ->when(in_array($status, self::STATUSES, true), function ($query) use ($status) {
                return $query->where('status', $status);
            })
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('ticket_code', 'like', "%{$search}%")
                      ->orWhere('plate_number', 'like', "%{$search}%")
                      ->orWhereHas('customer', function ($c) use ($search) {
                          $c->where('name', 'like', "%{$search}%");
                      });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $customers       = Customer::orderBy('name')->get();
        $activeMechanics = Mechanic::where('is_active', true)->orderBy('name')->get();
        $allMechanics    = Mechanic::orderBy('name')->get();
        $serviceTypes    = ServiceType::orderBy('name')->get();
        $statuses        = self::STATUSES;

        return view('service_orders.index', compact(
            'serviceOrders', 'search', 'status', 'statuses',
            'customers', 'activeMechanics', 'allMechanics', 'serviceTypes'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            $this->rules(),
            $this->messages(),
            $this->attributes()
        );

        $serviceType = ServiceType::findOrFail($validated['service_type_id']);
        $additional  = (int) ($validated['additional_cost'] ?? 0);

        $order = DB::transaction(function () use ($validated, $serviceType, $additional) {
            return ServiceOrder::create([
                ...$validated,
                'ticket_code'     => $this->generateTicketCode($validated['service_date']),
                'user_id'         => Auth::id(),
                'additional_cost' => $additional,
                'total_cost'      => $serviceType->base_price + $additional,
                'status'          => $validated['status'] ?? 'antri',
            ]);
        });

        return redirect()->route('service-orders.index')
            ->with('success', "Tiket servis {$order->ticket_code} berhasil dibuat.");
    }

    public function update(Request $request, ServiceOrder $serviceOrder)
    {
        $validated = $request->validate(
            $this->rules($serviceOrder),
            $this->messages(),
            $this->attributes()
        );

        $serviceType = ServiceType::findOrFail($validated['service_type_id']);
        $additional  = (int) ($validated['additional_cost'] ?? 0);

        $serviceOrder->update([
            ...$validated,
            'additional_cost' => $additional,
            'total_cost'      => $serviceType->base_price + $additional,
            'status'          => $validated['status'] ?? $serviceOrder->status,
        ]);

        return redirect()->route('service-orders.index')
            ->with('success', "Tiket servis {$serviceOrder->ticket_code} berhasil diperbarui.");
    }

    public function destroy(ServiceOrder $serviceOrder)
    {
        $code = $serviceOrder->ticket_code;
        $serviceOrder->delete();

        return redirect()->route('service-orders.index')
            ->with('success', "Tiket servis {$code} berhasil dihapus.");
    }

    /**
     * Kode tiket format OTF-YYYYMMDD-001 berdasarkan tanggal servis.
     * Memakai nomor urut terbesar + 1 (bukan count + 1) agar tetap unik
     * walaupun ada tiket yang pernah dihapus. Dipanggil di dalam transaksi
     * dengan lockForUpdate untuk mencegah bentrok saat input bersamaan.
     */
    private function generateTicketCode(string $serviceDate): string
    {
        $prefix = 'OTF-' . Carbon::parse($serviceDate)->format('Ymd') . '-';

        $lastNumber = ServiceOrder::where('ticket_code', 'like', $prefix . '%')
            ->lockForUpdate()
            ->pluck('ticket_code')
            ->map(fn ($code) => (int) substr($code, strlen($prefix)))
            ->max() ?? 0;

        return $prefix . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Saat tiket baru: mekanik wajib berstatus aktif.
     * Saat edit: mekanik aktif ATAU mekanik lama tiket tersebut (meski kini nonaktif).
     */
    private function rules(?ServiceOrder $serviceOrder = null): array
    {
        $mechanicRule = Rule::exists('mechanics', 'id')->where(function ($query) use ($serviceOrder) {
            $query->where('is_active', true);
            if ($serviceOrder) {
                $query->orWhere('id', $serviceOrder->mechanic_id);
            }
        });

        return [
            'customer_id'     => 'required|exists:customers,id',
            'mechanic_id'     => ['required', $mechanicRule],
            'service_type_id' => 'required|exists:service_types,id',
            'plate_number'    => 'required|string|max:15',
            'motor_model'     => 'required|string|max:100',
            'complaint'       => 'required|string',
            'additional_cost' => 'nullable|integer|min:0',
            'service_date'    => 'required|date',
            'status'          => 'nullable|in:' . implode(',', self::STATUSES),
        ];
    }

    private function messages(): array
    {
        return [
            'required'           => ':attribute wajib diisi.',
            'string'             => ':attribute harus berupa teks.',
            'max'                => ':attribute maksimal :max karakter.',
            'integer'            => ':attribute harus berupa angka bulat.',
            'additional_cost.min' => ':attribute tidak boleh kurang dari 0.',
            'date'               => ':attribute bukan format tanggal yang valid.',
            'in'                 => ':attribute yang dipilih tidak valid.',
            'exists'             => ':attribute yang dipilih tidak ditemukan.',
            'mechanic_id.exists' => 'Mekanik yang dipilih tidak ditemukan atau sudah nonaktif.',
        ];
    }

    private function attributes(): array
    {
        return [
            'customer_id'     => 'Pelanggan',
            'mechanic_id'     => 'Mekanik',
            'service_type_id' => 'Jenis layanan',
            'plate_number'    => 'Nomor polisi',
            'motor_model'     => 'Model motor',
            'complaint'       => 'Keluhan',
            'additional_cost' => 'Biaya tambahan',
            'service_date'    => 'Tanggal servis',
            'status'          => 'Status',
        ];
    }
}
