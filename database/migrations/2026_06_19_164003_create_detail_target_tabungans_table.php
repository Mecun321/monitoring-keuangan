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
    Schema::create('detail_target_tabungans', function (Blueprint $table) {

        $table->id();

        $table->foreignId('target_tabungan_id')
            ->constrained('target_tabungans')
            ->onDelete('cascade');

        $table->foreignId('user_id')
            ->constrained()
            ->onDelete('cascade');

        $table->date('tanggal');

        $table->decimal('nominal', 15, 2);

        $table->string('keterangan')->nullable();

        $table->timestamps();

    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_target_tabungans');
    }
};
