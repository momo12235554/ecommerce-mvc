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
    Schema::create('produits', function (Blueprint $table) {
        $table->id('id_p');
        $table->string('type_p');
        $table->string('designation_p');
        $table->decimal('prix_ht', 10, 2);
        $table->date('date_in');
        $table->dateTime('times_in');
        $table->integer('stock_p')->default(0);

        // Fonctionnalités supplémentaires du projet
        $table->decimal('ppromo', 5, 2)->default(0);
        $table->string('image_p')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produits');
    }
};
