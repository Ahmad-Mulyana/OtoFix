<?php

namespace App\Http\Controllers;

use App\Models\Mechanic;
use Illuminate\Http\Request;

class MechanicController extends Controller
{
    public function index()
    {
        // TODO: Langkah berikutnya - tampilkan halaman index mekanik (Bootstrap modal).
        abort(501, 'Fitur Mekanik belum tersedia.');
    }

    public function store(Request $request)
    {
        abort(501, 'Fitur Mekanik belum tersedia.');
    }

    public function update(Request $request, Mechanic $mechanic)
    {
        abort(501, 'Fitur Mekanik belum tersedia.');
    }

    public function destroy(Mechanic $mechanic)
    {
        abort(501, 'Fitur Mekanik belum tersedia.');
    }
}
