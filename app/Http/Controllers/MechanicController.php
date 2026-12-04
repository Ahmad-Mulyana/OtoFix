<?php

namespace App\Http\Controllers;

use App\Models\Mechanic;
use Illuminate\Http\Request;

class MechanicController extends Controller
{
    private const SPECIALIZATIONS = ['Mesin', 'Kelistrikan', 'CVT', 'Umum'];

    public function index(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('is_active'); // '1' = aktif, '0' = nonaktif, null = semua

        $mechanics = Mechanic::when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('pit', 'like', "%{$search}%")
                      ->orWhere('position', 'like', "%{$search}%")
                      ->orWhere('specialization', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, ['0', '1'], true), function ($query) use ($status) {
                return $query->where('is_active', (bool) $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $specializations = self::SPECIALIZATIONS;

        return view('mechanics.index', compact('mechanics', 'search', 'status', 'specializations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules(), $this->messages(), $this->attributes());

        Mechanic::create($validated);
        return redirect()->route('mechanics.index')->with('success', 'Data mekanik berhasil ditambahkan.');
    }

    public function update(Request $request, Mechanic $mechanic)
    {
        $validated = $request->validate($this->rules(), $this->messages(), $this->attributes());

        $mechanic->update($validated);
        return redirect()->route('mechanics.index')->with('success', 'Data mekanik berhasil diperbarui.');
    }

    public function destroy(Mechanic $mechanic)
    {
        if ($mechanic->serviceOrders()->exists()) {
            return redirect()->back()->with(
                'error',
                "Mekanik {$mechanic->name} tidak dapat dihapus karena sudah pernah menangani tiket servis. Silakan ubah statusnya menjadi Nonaktif."
            );
        }

        $mechanic->delete();
        return redirect()->route('mechanics.index')->with('success', 'Data mekanik berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'name'           => 'required|string|max:100',
            'pit'            => 'nullable|string|max:20',
            'position'       => 'required|string|max:50',
            'specialization' => 'required|in:' . implode(',', self::SPECIALIZATIONS),
            'phone'          => 'required|numeric|digits_between:10,15',
            'is_active'      => 'required|boolean',
        ];
    }

    private function messages(): array
    {
        return [
            'required'       => ':attribute wajib diisi.',
            'string'         => ':attribute harus berupa teks.',
            'max'            => ':attribute maksimal :max karakter.',
            'in'             => ':attribute yang dipilih tidak valid.',
            'numeric'        => ':attribute hanya boleh berisi angka.',
            'digits_between' => ':attribute harus terdiri dari :min sampai :max digit.',
            'boolean'        => ':attribute harus bernilai Aktif atau Nonaktif.',
        ];
    }

    private function attributes(): array
    {
        return [
            'name'           => 'Nama mekanik',
            'pit'            => 'Pit',
            'position'       => 'Jabatan',
            'specialization' => 'Spesialisasi',
            'phone'          => 'Nomor telepon',
            'is_active'      => 'Status',
        ];
    }
}
