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
       Schema::create('abouts', function (Blueprint $table) {
    $table->id();

    $table->string('name');                          
    $table->string('image');            
    $table->string('email')->unique();              
    $table->string('phone', 20);        
    $table->string('website');          
    $table->unsignedTinyInteger('age'); 
    $table->string('education');       
    $table->string('address');          
    $table->enum('freelance', ['Available', 'Not Available']); 
    $table->text('desc');               
    $table->enum('status', ['Active', 'Inactive']); 
    $table->timestamps();                           
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('abouts');
    }
};
