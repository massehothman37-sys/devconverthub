<?php

namespace App\Http\Controllers;

use App\Models\Tool;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index()
    {
        $tools = Tool::where('is_active', true)->get();

        return response()->view('sitemap', compact('tools'))
            ->header('Content-Type', 'text/xml');
    }

    public function robots()
    {
        return response()->view('robots')
            ->header('Content-Type', 'text/plain');
    }
}
