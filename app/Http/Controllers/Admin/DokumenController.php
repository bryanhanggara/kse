<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DokumenController extends Controller
{
    public function index()
    {
        $documents = Document::orderBy('sort_order')->paginate(10);
        return view('admin.dokumen.index', compact('documents'));
    }

    public function create()
    {
        return view('admin.dokumen.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'file' => ['required', 'file', 'mimes:pdf', 'max:10240'],
        ]);

        $path = $request->file('file')->store('documents', 'public');

        Document::create([
            'title' => $validated['title'],
            'file_path' => $path,
        ]);

        return redirect()->route('admin.dokumen.index')->with('success', 'Dokumen berhasil ditambahkan.');
    }

    public function edit(Document $dokuman)
    {
        return view('admin.dokumen.edit', ['document' => $dokuman]);
    }

    public function update(Request $request, Document $dokuman)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'file' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
        ]);

        $dokuman->update(['title' => $validated['title']]);

        if ($request->hasFile('file')) {
            Storage::disk('public')->delete($dokuman->file_path);
            $path = $request->file('file')->store('documents', 'public');
            $dokuman->update(['file_path' => $path]);
        }

        return redirect()->route('admin.dokumen.index')->with('success', 'Dokumen berhasil diperbarui.');
    }

    public function destroy(Document $dokuman)
    {
        Storage::disk('public')->delete($dokuman->file_path);
        $dokuman->delete();
        return redirect()->route('admin.dokumen.index')->with('success', 'Dokumen berhasil dihapus.');
    }
}
