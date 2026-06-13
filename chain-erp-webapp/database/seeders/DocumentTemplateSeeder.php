<?php

namespace Database\Seeders;

use App\Models\DocumentTemplate;
use Illuminate\Database\Seeder;

class DocumentTemplateSeeder extends Seeder
{
    public function run(): void
    {
        DocumentTemplate::updateOrCreate(
            ['document_code' => 'PO'],
            [
                'document_name' => 'Purchase Order (Pesanan Pembelian)',
                'company_name' => 'PT. FUBORU INDONESIA',
                'company_address' => 'Jl. Raya Berbek Industri VII No. 12, Sidoarjo, Jawa Timur',
                'company_contact' => 'Telp: (031) 1234567 | Email: info@fuboru.co.id',
                'opening_text' => 'Dengan hormat, Melalui surat ini kami bermaksud memesan barang/material dengan rincian sebagai berikut:',
                'closing_text' => 'Mohon dikirimkan sesuai dengan estimasi tanggal pengiriman. Pembayaran akan dilakukan sesuai termin yang disepakati.',
                'signatory_name' => 'Budi Manager',
                'signatory_role' => 'Manager Procurement'
            ]
        );

        DocumentTemplate::updateOrCreate(
            ['document_code' => 'SPK'],
            [
                'document_name' => 'Surat Perintah Kerja (Work Order)',
                'company_name' => 'PT. FUBORU INDONESIA',
                'company_address' => 'Jl. Raya Berbek Industri VII No. 12, Sidoarjo, Jawa Timur',
                'company_contact' => 'Telp: (031) 1234567 | Email: info@fuboru.co.id',
                'opening_text' => 'Diinstruksikan kepada tim produksi untuk segera melaksanakan pekerjaan dengan rincian berikut:',
                'closing_text' => 'Harap diselesaikan sesuai dengan target waktu dan menjaga standar Quality Control (QC).',
                'signatory_name' => 'Zidan Admin',
                'signatory_role' => 'Kepala Pabrik (Plant Manager)'
            ]
        );
    }
}
