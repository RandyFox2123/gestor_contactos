<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contacto extends Model
{
    protected $table = 'contactos';
    protected $primaryKey = 'id_contacto';
    
    protected $fillable = [
        'nombre', 'apellido', 'telefono1', 'telefono2', 
        'telefono3', 'correo', 'detalles', 'fk_tipo_contacto'
    ];
    

    public function tipo_contacto()
    {
        return $this->belongsTo(Tipo_Contacto::class, 'fk_tipo_contacto', 'id_tipo_contacto');
    }
}
