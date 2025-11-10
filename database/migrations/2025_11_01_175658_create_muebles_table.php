<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('muebles', function (Blueprint $table) {
        $table->id(); // ID autoincremental

        // Campos personalizados:
        $table->string('nombre');                  
        $table->string('tipo')->nullable();        
        $table->string('material')->nullable();    
        $table->decimal('precio', 10, 2);          
        $table->integer('stock')->default(0);      

        $table->timestamps(); // created_at / updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('muebles');
    }
};
