<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subnet extends Model
{
    use HasFactory;

    protected $fillable = [
        'ip_block_id',
        'network',
        'prefix',
        'first_ip',
        'second_ip',
        'broadcast',
        'status',
    ];

    public function ipBlock()
    {
        return $this->belongsTo(IpBlock::class);
    }
public function backboneLink()
{
    return $this->hasOne(BackboneLink::class);
}
}
