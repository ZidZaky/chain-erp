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
