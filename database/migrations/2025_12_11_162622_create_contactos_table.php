<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contactos', function (Blueprint $table) {
            $table->id('id_contacto');                   
            $table->string('nombre', 250);              
            $table->string('apellido', 250)->nullable(); 
            $table->string('telefono1', 15);             
            $table->string('telefono2', 15)->nullable(); 
            $table->string('telefono3', 15)->nullable(); 
            $table->string('correo')->nullable();        
            $table->text('detalles')->nullable();        

            $table->foreignId('fk_tipo_contacto')
                  ->constrained('tipo_contacto', 'id_tipo_contacto')
                  ->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contactos');
    }
};

