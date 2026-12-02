<?php

namespace App\Http\Controllers;

class ComdevController extends Controller
{
    public function show(string $slug)
    {
        $programs = config('comdev');
        abort_unless(isset($programs[$slug]), 404);

        return view('comdev.show', [
            'slug' => $slug,
            'program' => $programs[$slug],
        ]);
    }
}
