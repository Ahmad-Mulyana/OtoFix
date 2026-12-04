<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Mechanic;
use App\Models\ServiceOrder;
use App\Models\ServiceType;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     * Memakai firstOrCreate / updateOrCreate agar aman dijalankan berulang.
     */
    public function run(): void
    {
        // ===== Users =====
        $admin = User::updateOrCreate(
            ['email' => 'admin@otofix.id'],
            ['name' => 'Administrator OtoFix', 'password' => Hash::make('password'), 'role' => 'admin']
        );

        $kasir = User::updateOrCreate(
            ['email' => 'kasir@otofix.id'],
            ['name' => 'Kasir OtoFix', 'password' => Hash::make('password'), 'role' => 'kasir']
        );

        // ===== Customers =====
        $customers = collect([
            ['name' => 'Budi Santoso',    'phone' => '081221234567', 'email' => 'budi.santoso@gmail.com', 'city' => 'Bandung', 'address' => 'Jl. Dipatiukur No. 35, Lebakgede, Coblong'],
            ['name' => 'Siti Nurhaliza',  'phone' => '082118765432', 'email' => 'siti.nur@yahoo.com',     'city' => 'Bandung', 'address' => 'Jl. Buah Batu No. 120, Turangga, Lengkong'],
            ['name' => 'Asep Suryana',    'phone' => '085722334455', 'email' => null,                     'city' => 'Bandung', 'address' => 'Jl. Soekarno-Hatta No. 456, Batununggal, Bandung Kidul'],
            ['name' => 'Dewi Lestari',    'phone' => '081394567890', 'email' => 'dewi.lestari@gmail.com', 'city' => 'Bandung', 'address' => 'Jl. Setiabudi No. 78, Hegarmanah, Cidadap'],
            ['name' => 'Rizky Pratama',   'phone' => '087821098765', 'email' => 'rizky.p@outlook.com',    'city' => 'Bandung', 'address' => 'Jl. Antapani Lama No. 12, Antapani Tengah, Antapani'],
        ])->map(fn ($c) => Customer::updateOrCreate(['phone' => $c['phone']], $c));

        // ===== Mechanics =====
        $mechanics = collect([
            ['name' => 'Ujang Hermawan', 'pit' => 'Pit 1', 'position' => 'Kepala Mekanik',  'specialization' => 'Mesin',       'phone' => '081312340001', 'is_active' => true],
            ['name' => 'Dadan Ramdani',  'pit' => 'Pit 2', 'position' => 'Mekanik Senior',  'specialization' => 'Kelistrikan', 'phone' => '081312340002', 'is_active' => true],
            ['name' => 'Yusuf Maulana',  'pit' => 'Pit 3', 'position' => 'Mekanik',         'specialization' => 'CVT',         'phone' => '081312340003', 'is_active' => true],
            ['name' => 'Cecep Supriatna', 'pit' => 'Pit 4', 'position' => 'Mekanik Junior', 'specialization' => 'Umum',        'phone' => '081312340004', 'is_active' => false],
        ])->map(fn ($m) => Mechanic::updateOrCreate(['phone' => $m['phone']], $m));

        // ===== Service Types =====
        $serviceTypes = collect([
            ['name' => 'Servis Ringan',   'description' => 'Pengecekan rem, rantai, busi, dan filter udara.',          'base_price' => 75000,  'estimated_minutes' => 45],
            ['name' => 'Ganti Oli',       'description' => 'Penggantian oli mesin beserta pengecekan kebocoran.',       'base_price' => 55000,  'estimated_minutes' => 20],
            ['name' => 'Servis CVT',      'description' => 'Pembersihan dan pelumasan CVT, cek v-belt dan roller.',     'base_price' => 120000, 'estimated_minutes' => 60],
            ['name' => 'Tune Up Lengkap', 'description' => 'Servis menyeluruh: injeksi/karburator, throttle body, CVT.', 'base_price' => 200000, 'estimated_minutes' => 120],
        ])->map(fn ($s) => ServiceType::updateOrCreate(['name' => $s['name']], $s));

        // ===== Service Orders =====
        // [customer idx, mechanic idx, service type idx, user, plat, motor, keluhan, biaya tambahan, status]
        $orders = [
            [0, 0, 3, $admin, 'D 1234 ABC', 'Honda Vario 125',    'Mesin brebet saat digas dan tarikan berat.',        35000, 'diambil'],
            [1, 2, 2, $kasir, 'D 5678 XYZ', 'Yamaha NMAX 155',    'Ada bunyi kasar dari CVT saat akselerasi.',          45000, 'selesai'],
            [2, 1, 0, $kasir, 'D 4321 KLM', 'Honda Beat Street',  'Lampu depan sering mati dan klakson lemah.',         25000, 'dikerjakan'],
            [3, 0, 1, $admin, 'D 8765 PQR', 'Suzuki Satria F150', 'Ganti oli rutin, sudah lewat 3.000 km.',                 0, 'dikerjakan'],
            [4, 2, 2, $kasir, 'D 2468 STU', 'Honda PCX 160',      'Motor bergetar saat mulai jalan (gredek).',          60000, 'antri'],
            [0, 1, 0, $kasir, 'D 1357 VWX', 'Yamaha Mio M3',      'Servis berkala dan cek aki karena susah distarter.',     0, 'antri'],
        ];

        foreach ($orders as $i => [$c, $m, $s, $user, $plate, $motor, $complaint, $additional, $status]) {
            $serviceType = $serviceTypes[$s];

            ServiceOrder::updateOrCreate(
                ['ticket_code' => sprintf('OTF-20261203-%03d', $i + 1)],
                [
                    'user_id'         => $user->id,
                    'customer_id'     => $customers[$c]->id,
                    'mechanic_id'     => $mechanics[$m]->id,
                    'service_type_id' => $serviceType->id,
                    'plate_number'    => $plate,
                    'motor_model'     => $motor,
                    'complaint'       => $complaint,
                    'additional_cost' => $additional,
                    'total_cost'      => $serviceType->base_price + $additional,
                    'status'          => $status,
                    'service_date'    => '2026-12-03',
                ]
            );
        }
    }
}
