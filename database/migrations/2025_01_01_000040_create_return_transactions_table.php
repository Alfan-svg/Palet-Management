<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('return_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('return_number', 30)->unique()->comment('Nomor pengembalian unik, BR-001');
            $table->date('return_date');
            $table->foreignId('customer_id')->constrained('customers')->restrictOnDelete();
            $table->foreignId('outgoing_transaction_id')->constrained('outgoing_transactions')->restrictOnDelete()->comment('Referensi transaksi keluar, BR-003');
            $table->foreignId('pallet_type_id')->constrained('pallet_types')->restrictOnDelete();
            $table->unsignedInteger('quantity')->comment('Jumlah palet dikembalikan');
            $table->enum('condition', ['good', 'damaged', 'lost'])->default('good')->comment('Kondisi palet, BR-007, BR-008');
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete()->comment('Petugas pencatat, BR-006');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('return_date');
            $table->index('condition');
            $table->index(['customer_id', 'pallet_type_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('return_transactions');
    }
};
