<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    protected $table = 'proveedores';

    public $timestamps = false;

    protected $fillable = ['nombre_empresa', 'contacto', 'telefono', 'correo', 'direccion'];

    public function productos()
    {
        return $this->hasMany(Producto::class, 'proveedor_id');
    }
}
