<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Category;
use App\Models\Tool;
use App\Models\Workspace;

class HomeController extends Controller
{
    public function index()
    {
        $workspace = Workspace::current();

        $categories = Category::with('tools')
            ->when($workspace, function ($query) use ($workspace) {
                $query->where('workspace_id', $workspace->id);
            })
            ->get();

        $popularTools = Tool::where('is_active', true)
            ->when($workspace, function ($query) use ($workspace) {
                $query->where('workspace_id', $workspace->id);
            })
            ->with('category')
            ->orderByDesc('popular_score')
            ->limit(8)
            ->get();
            
        return view('home.index', compact('categories', 'popularTools'));
    }

    public function allTools()
    {
        $workspace = Workspace::current();

        $tools = Tool::where('is_active', true)
            ->when($workspace, function ($query) use ($workspace) {
                $query->where('workspace_id', $workspace->id);
            })
            ->with('category')
            ->orderBy('name')
            ->get();
        return view('tools.index', compact('tools'));
    }

    public function category($slug)
    {
        $workspace = Workspace::current();

        $category = Category::where('slug', $slug)
            ->when($workspace, function ($query) use ($workspace) {
                $query->where('workspace_id', $workspace->id);
            })
            ->with('tools')
            ->firstOrFail();
        return view('categories.show', compact('category'));
    }
}
