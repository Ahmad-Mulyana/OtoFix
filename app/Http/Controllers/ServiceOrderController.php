<?php

namespace App\Http\Controllers;

use App\Models\ServiceOrder;
use Illuminate\Http\Request;

class ServiceOrderController extends Controller
{
    public function index()
    {
        // TODO: Langkah berikutnya - tampilkan halaman index order servis (Bootstrap modal).
        abort(501, 'Fitur Order Servis belum tersedia.');
    }

    public function store(Request $request)
    {
        abort(501, 'Fitur Order Servis belum tersedia.');
    }

    public function update(Request $request, ServiceOrder $serviceOrder)
    {
        abort(501, 'Fitur Order Servis belum tersedia.');
    }

    public function destroy(ServiceOrder $serviceOrder)
    {
        abort(501, 'Fitur Order Servis belum tersedia.');
    }
}
