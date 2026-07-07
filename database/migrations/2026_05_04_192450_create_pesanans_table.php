<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /**
         * Run the migrations.
        */
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();
            $table->string('no_pesanan');
            $table->dateTime('tanggal');
            $table->string('pelanggan');
            $table->string('telepon');
            $table->foreignId('product_id')
                  ->constrained('products')
                  ->cascadeOnDelete();
            $table->integer('jumlah');
            $table->integer('total');
            $table->enum('status', ['Pending', 'Process', 'Completed', 'Cancelled' ]);
            $table->timestamps();
        });
    }

    /**
     * Run the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};