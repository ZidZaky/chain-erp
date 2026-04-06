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
        Schema::create('document_templates', function (Blueprint $table) {
            $table->id();
            $table->string('document_code')->unique(); // Misal: 'PO', 'SPK'
            $table->string('document_name'); // Misal: 'Purchase Order'
            $table->string('company_name')->nullable();
            $table->text('company_address')->nullable();
            $table->string('company_contact')->nullable();
            $table->text('opening_text')->nullable(); // Kalimat pembuka
            $table->text('closing_text')->nullable(); // Kalimat penutup / Catatan
            $table->string('signatory_name')->nullable(); // Nama Penandatangan default
            $table->string('signatory_role')->nullable(); // Jabatan Penandatangan
            $table->string('kop_image')->nullable(); // Untuk menyimpan path gambar Kop Surat
            $table->string('ttd_image')->nullable(); // Untuk menyimpan path gambar Tanda Tangan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_templates');
    }
};
