<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Models\ProgramPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProgramController extends Controller
{
    public function index()
    {
        $programs = Program::withCount('photos')->latest()->paginate(10);
        return view('admin.program.index', compact('programs'));
    }

    public function create()
    {
        return view('admin.program.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'photos' => ['nullable', 'array'],
            'photos.*' => ['image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120'],
        ]);

        $program = Program::create([
            'title' => $validated['title'],
            'content' => $validated['content'] ?? null,
        ]);

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $index => $photo) {
                $path = $photo->store('program-photos', 'public');
                $program->photos()->create([
                    'path' => $path,
                    'sort_order' => $index,
                ]);
            }
        }

        return redirect()->route('admin.program.index')->with('success', 'Program berhasil ditambahkan.');
    }

    public function edit(Program $program)
    {
        $program->load('photos');
        return view('admin.program.edit', compact('program'));
    }

    public function update(Request $request, Program $program)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'photos' => ['nullable', 'array'],
            'photos.*' => ['image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120'],
            'remove_photos' => ['nullable', 'array'],
            'remove_photos.*' => ['exists:program_photos,id'],
        ]);

        $program->update([
            'title' => $validated['title'],
            'content' => $validated['content'] ?? null,
        ]);

        if (!empty($validated['remove_photos'])) {
            $photosToRemove = $program->photos()->whereIn('id', $validated['remove_photos'])->get();
            foreach ($photosToRemove as $photo) {
                Storage::disk('public')->delete($photo->path);
                $photo->delete();
            }
        }

        if ($request->hasFile('photos')) {
            $maxOrder = $program->photos()->max('sort_order') ?? -1;
            foreach ($request->file('photos') as $photo) {
                $maxOrder++;
                $path = $photo->store('program-photos', 'public');
                $program->photos()->create([
                    'path' => $path,
                    'sort_order' => $maxOrder,
                ]);
            }
        }

        return redirect()->route('admin.program.index')->with('success', 'Program berhasil diperbarui.');
    }

    public function destroy(Program $program)
    {
        foreach ($program->photos as $photo) {
            Storage::disk('public')->delete($photo->path);
        }
        $program->delete();
        return redirect()->route('admin.program.index')->with('success', 'Program berhasil dihapus.');
    }
}
