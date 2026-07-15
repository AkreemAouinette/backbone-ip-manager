<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BackboneLink extends Model
{
    use HasFactory;

    protected $fillable = [
        'router_a_id',
        'router_b_id',
        'interface_a',
        'interface_b',
        'subnet_id',
        'description',
    ];

    public function routerA()
    {
        return $this->belongsTo(RouterDevice::class, 'router_a_id');
    }

    public function routerB()
    {
        return $this->belongsTo(RouterDevice::class, 'router_b_id');
    }

    public function subnet()
    {
        return $this->belongsTo(Subnet::class);
    }
}
