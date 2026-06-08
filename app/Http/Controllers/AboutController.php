<?php

namespace App\Http\Controllers;

use App\Models\Tentang;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    /**
     * Display the about page with data from `tentangs` table.
     */
    public function index()
    {
        $tentang = Tentang::first();

        return view('pages.about', compact('tentang'));
    }
}
