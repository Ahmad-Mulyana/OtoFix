<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceOrder extends Model
{
    protected $fillable = [
        'ticket_code',
        'user_id',
        'customer_id',
        'mechanic_id',
        'service_type_id',
        'plate_number',
        'motor_model',
        'complaint',
        'additional_cost',
        'total_cost',
        'status',
        'service_date',
    ];

    protected $casts = [
        'service_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function mechanic()
    {
        return $this->belongsTo(Mechanic::class);
    }

    public function serviceType()
    {
        return $this->belongsTo(ServiceType::class);
    }
}
