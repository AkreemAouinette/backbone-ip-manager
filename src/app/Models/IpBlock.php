<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IpBlock extends Model
{
    use HasFactory;

    protected $fillable = [
        'network',
        'prefix',
        'description',
    ];

public function subnets()
{
    return $this->hasMany(Subnet::class);
}
}
