<?php

namespace App\Http\Controllers;

use App\Models\Criticare;
use Illuminate\Http\Request;

class CriticareController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email'],
            'angkatan' => ['nullable', 'string', 'max:10'],
            'fakultas' => ['nullable', 'string', 'max:50'],
            'jurusan' => ['nullable', 'string', 'max:100'],
            'gen' => ['nullable', 'string', 'max:50'],
            'pesan' => ['required', 'string', 'max:5000'],
        ]);

        Criticare::create($validated);

        return back()->with('criticare_success', 'Terima kasih! Pesan kamu telah dikirim. Aspirasi kamu akan kami tindak lanjuti.');
    }
}
