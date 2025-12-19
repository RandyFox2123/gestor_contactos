<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tipo_Contacto extends Model
{
    protected $table = 'tipo_contacto'; 
    
    protected $primaryKey = 'id_tipo_contacto';
    
    protected $fillable = [
        'desc_tipo_contacto',
    ];

    public function contactos()
    {
        return $this->hasMany(Contacto::class, 'fk_tipo_contacto', 'id_tipo_contacto');
    }
}

