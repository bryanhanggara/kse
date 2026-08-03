<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Document;
use App\Models\Program;

class LandingController extends Controller
{
    /**
     * Landing page (Home)
     */
    public function index()
    {
        return view('landing.index');
    }

    /**
     * About Us
     */
    public function about()
    {
        return view('about');
    }

    /**
     * Programs (Program Kerja)
     */
    public function programs()
    {
        $programs = Program::with('photos')->latest()->get();
        return view('programs', compact('programs'));
    }

    /**
     * Detail Program
     */
    public function programDetail(Program $program)
    {
        $program->load('photos');
        return view('program-detail', compact('program'));
    }

    /**
     * Blog & News
     */
    public function blog()
    {
        $blogs = Blog::with('photos')
            ->orderByDesc('activity_date')
            ->orderByDesc('created_at')
            ->get();
        return view('blog', compact('blogs'));
    }

    /**
     * Detail Blog
     */
    public function blogDetail(Blog $blog)
    {
        $blog->load('photos');
        return view('blog-detail', compact('blog'));
    }

    /**
     * Dokumen
     */
    public function dokumen()
    {
        $documents = Document::orderBy('sort_order')->get();
        return view('dokumen', compact('documents'));
    }

    /**
     * Absen Kegiatan
     */
    public function absen()
    {
        return view('absen');
    }

    /**
     * Criticare Forum
     */
    public function forum()
    {
        return view('forum');
    }

    /**
     * CritiCare (alias untuk forum)
     */
    public function criticare()
    {
        return view('forum');
    }
}
