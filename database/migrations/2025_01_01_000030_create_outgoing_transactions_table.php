<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('outgoing_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_number', 30)->unique()->comment('Nomor transaksi unik, BR-001');
            $table->date('transaction_date');
            $table->foreignId('customer_id')->constrained('customers')->restrictOnDelete();
            $table->foreignId('pallet_type_id')->constrained('pallet_types')->restrictOnDelete();
            $table->unsignedInteger('quantity')->comment('Jumlah palet keluar');
            $table->unsignedInteger('returned_quantity')->default(0)->comment('Jumlah yang sudah dikembalikan');
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete()->comment('Petugas pencatat, BR-006');
            $table->text('notes')->nullable();
            $table->enum('status', ['open', 'partial', 'closed'])->default('open')->comment('open=belum kembali, partial=sebagian, closed=lunas');
            $table->timestamps();
            $table->softDeletes();

            $table->index('transaction_date');
            $table->index('status');
            $table->index(['customer_id', 'pallet_type_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('outgoing_transactions');
    }
};
