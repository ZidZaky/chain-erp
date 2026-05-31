<?php

namespace App\Http\Controllers;

use App\Models\DocumentTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentTemplateController extends Controller
{
    public function index()
    {
        $templates = DocumentTemplate::all();
        return view('templates.index', compact('templates'));
    }

    public function create()
    {
        return view('templates.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'document_code' => 'required|unique:document_templates,document_code',
            'document_name' => 'required|string',
            'kop_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'ttd_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'document_code.required' => 'Kode dokumen wajib diisi.',
            'document_code.unique' => 'Kode dokumen sudah terdaftar.',
            'document_name.required' => 'Nama dokumen wajib diisi.',
            'kop_image.image' => 'Kop surat harus berupa file gambar.',
            'kop_image.mimes' => 'Format kop surat harus jpeg, png, atau jpg.',
            'kop_image.max' => 'Ukuran file kop surat maksimal 2MB.',
            'ttd_image.image' => 'Tanda tangan harus berupa file gambar.',
            'ttd_image.mimes' => 'Format tanda tangan harus jpeg, png, atau jpg.',
            'ttd_image.max' => 'Ukuran file tanda tangan maksimal 2MB.',
        ]);

        $data = $request->all();

        // Proses Upload Kop Surat
        if ($request->hasFile('kop_image')) {
            $data['kop_image'] = $request->file('kop_image')->store('templates', 'public');
        }

        // Proses Upload Tanda Tangan
        if ($request->hasFile('ttd_image')) {
            $data['ttd_image'] = $request->file('ttd_image')->store('templates', 'public');
        }

        DocumentTemplate::create($data);
        return redirect()->route('templates.index')->with('success', 'Template baru berhasil dibuat!');
    }

    public function edit($id)
    {
        $template = DocumentTemplate::findOrFail($id);
        return view('templates.edit', compact('template'));
    }

    public function update(Request $request, $id)
    {
        $template = DocumentTemplate::findOrFail($id);

        $request->validate([
            'document_name' => 'required|string',
            'company_name' => 'required|string',
            'company_address' => 'required|string',
            'company_contact' => 'required|string',
        ], [
            'document_name.required' => 'Nama dokumen wajib diisi.',
            'company_name.required' => 'Nama perusahaan wajib diisi.',
            'company_address.required' => 'Alamat perusahaan wajib diisi.',
            'company_contact.required' => 'Kontak perusahaan wajib diisi.',
        ]);

        $data = $request->all();

        if ($request->hasFile('kop_image')) {
            if ($template->kop_image) Storage::disk('public')->delete($template->kop_image); // Hapus foto lama
            $data['kop_image'] = $request->file('kop_image')->store('templates', 'public');
        }

        if ($request->hasFile('ttd_image')) {
            if ($template->ttd_image) Storage::disk('public')->delete($template->ttd_image);
            $data['ttd_image'] = $request->file('ttd_image')->store('templates', 'public');
        }

        $template->update($data);
        return redirect()->route('templates.index')->with('success', 'Template ' . $template->document_name . ' berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $template = DocumentTemplate::findOrFail($id);
        if ($template->kop_image) Storage::disk('public')->delete($template->kop_image);
        if ($template->ttd_image) Storage::disk('public')->delete($template->ttd_image);

        $template->delete();
        return back()->with('success', 'Template berhasil dihapus.');
    }
}
