<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IpTroncal extends Model
{
    use HasFactory;
        protected $table = 'ip_troncales'; // <- Esto indica la tabla correcta


    protected $fillable = ['proveedor_id', 'ip_troncal', 'ip_troncal_secundaria'];

    public function proveedor()
    {
        return $this->belongsTo(ProveedorTelefonia::class, 'proveedor_id');
    }
}
