<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSection;
use Illuminate\Http\Request;

class HeroController extends Controller
{
    public function index()
    {
        $heroes = HeroSection::latest()->get();

        return view('admin.hero.index', compact('heroes'));
    }
}
