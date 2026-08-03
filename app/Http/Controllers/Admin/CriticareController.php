<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Criticare;

class CriticareController extends Controller
{
    public function index()
    {
        $criticares = Criticare::latest()->paginate(15);
        return view('admin.criticare.index', compact('criticares'));
    }

    public function show(Criticare $criticare)
    {
        return view('admin.criticare.show', compact('criticare'));
    }
}
