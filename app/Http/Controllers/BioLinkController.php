<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;

class BioLinkController extends Controller
{
    public function __invoke(User $user)
    {
        $user->load(['links' => fn($q) => $q->orderBy('sort')]);

        return view('bio-links', compact('user'));
    }
}
