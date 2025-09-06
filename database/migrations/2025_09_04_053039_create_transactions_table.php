<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('no_penjualan')->unique();
            $table->bigInteger('total_price');
            $table->string('discount_type')->nullable();
            $table->bigInteger('discount_value')->nullable();
            $table->integer('tax_value')->nullable();
            $table->bigInteger('final_price');
            $table->string('status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
