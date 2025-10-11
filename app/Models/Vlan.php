<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vlan extends Model
{
    use HasFactory;

    protected $fillable = ['vlan', 'oficina_id', 'ip', 'dhcp'];

    public function oficina()
    {
        return $this->belongsTo(MigracionOficina::class);
    }
}
