<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::withCount('photos')->latest()->paginate(10);
        return view('admin.blog.index', compact('blogs'));
    }

    public function create()
    {
        return view('admin.blog.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'activity_date' => ['required', 'date'],
            'photos' => ['nullable', 'array'],
            'photos.*' => ['image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120'],
        ]);

        $blog = Blog::create([
            'title' => $validated['title'],
            'content' => $validated['content'] ?? null,
            'activity_date' => $validated['activity_date'],
        ]);

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $index => $photo) {
                $path = $photo->store('blog-photos', 'public');
                $blog->photos()->create([
                    'path' => $path,
                    'sort_order' => $index,
                ]);
            }
        }

        return redirect()->route('admin.blog.index')->with('success', 'Blog berhasil ditambahkan.');
    }

    public function edit(Blog $blog)
    {
        $blog->load('photos');
        return view('admin.blog.edit', compact('blog'));
    }

    public function update(Request $request, Blog $blog)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'activity_date' => ['required', 'date'],
            'photos' => ['nullable', 'array'],
            'photos.*' => ['image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120'],
            'remove_photos' => ['nullable', 'array'],
            'remove_photos.*' => ['exists:blog_photos,id'],
        ]);

        $blog->update([
            'title' => $validated['title'],
            'content' => $validated['content'] ?? null,
            'activity_date' => $validated['activity_date'],
        ]);

        if (!empty($validated['remove_photos'])) {
            $photosToRemove = $blog->photos()->whereIn('id', $validated['remove_photos'])->get();
            foreach ($photosToRemove as $photo) {
                Storage::disk('public')->delete($photo->path);
                $photo->delete();
            }
        }

        if ($request->hasFile('photos')) {
            $maxOrder = $blog->photos()->max('sort_order') ?? -1;
            foreach ($request->file('photos') as $photo) {
                $maxOrder++;
                $path = $photo->store('blog-photos', 'public');
                $blog->photos()->create([
                    'path' => $path,
                    'sort_order' => $maxOrder,
                ]);
            }
        }

        return redirect()->route('admin.blog.index')->with('success', 'Blog berhasil diperbarui.');
    }

    public function destroy(Blog $blog)
    {
        foreach ($blog->photos as $photo) {
            Storage::disk('public')->delete($photo->path);
        }
        $blog->delete();
        return redirect()->route('admin.blog.index')->with('success', 'Blog berhasil dihapus.');
    }
}
