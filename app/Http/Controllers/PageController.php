<?php

namespace App\Http\Controllers;

use App\Models\Project;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.about');
    }

    public function services()
    {
        return view('pages.services');
    }

    public function portfolio()
    {
        $projects = Project::withImage()->orderBy('sort_order')->orderBy('title')->get();

        return view('pages.portfolio', compact('projects'));
    }

    public function contact()
    {
        return view('pages.contact');
    }
}