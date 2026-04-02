<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Workspace;
use App\Models\Tool;
use App\Models\Category;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        $workspace = Workspace::current();

        $stats = [
            'total_tools' => Tool::when($workspace, function ($query) use ($workspace) {
                $query->where('workspace_id', $workspace->id);
            })->count(),
            'total_categories' => Category::when($workspace, function ($query) use ($workspace) {
                $query->where('workspace_id', $workspace->id);
            })->count(),
            'active_tools' => Tool::when($workspace, function ($query) use ($workspace) {
                $query->where('workspace_id', $workspace->id);
            })->where('is_active', true)->count(),
            'total_users' => User::count(),
        ];
        $tools = Tool::when($workspace, function ($query) use ($workspace) {
                $query->where('workspace_id', $workspace->id);
            })
            ->with('category')
            ->latest()
            ->paginate(10);
        return view('admin.dashboard', compact('stats', 'tools'));
    }

    public function createTool()
    {
        $workspace = Workspace::current();
        $categories = Category::when($workspace, function ($query) use ($workspace) {
            $query->where('workspace_id', $workspace->id);
        })->get();

        return view('admin.create-tool', compact('categories'));
    }

    public function storeTool(Request $request)
    {
        $workspace = Workspace::current();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:tools,slug',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'is_active' => 'required|boolean',
            'popular_score' => 'nullable|integer',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
        ]);

        $data['workspace_id'] = $workspace ? $workspace->id : null;
        $data['popular_score'] = $data['popular_score'] ?? 0;

        Tool::create($data);

        return redirect()->route('admin.dashboard')->with('success', 'Tool created successfully');
    }

    public function editTool($id)
    {
        $workspace = Workspace::current();
        $tool = Tool::when($workspace, function ($query) use ($workspace) {
                $query->where('workspace_id', $workspace->id);
            })
            ->findOrFail($id);

        $categories = Category::when($workspace, function ($query) use ($workspace) {
            $query->where('workspace_id', $workspace->id);
        })->get();

        return view('admin.edit-tool', compact('tool', 'categories'));
    }

    public function updateTool(Request $request, $id)
    {
        $workspace = Workspace::current();
        $tool = Tool::when($workspace, function ($query) use ($workspace) {
                $query->where('workspace_id', $workspace->id);
            })
            ->findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'is_active' => 'required|boolean',
            'popular_score' => 'required|integer',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
        ]);

        $tool->update($data);

        return redirect()->route('admin.dashboard')->with('success', 'Tool updated successfully');
    }

    public function categories()
    {
        $workspace = Workspace::current();
        $categories = Category::when($workspace, function ($query) use ($workspace) {
            $query->where('workspace_id', $workspace->id);
        })->get();

        return view('admin.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $workspace = Workspace::current();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug',
            'description' => 'nullable|string',
        ]);

        $data['workspace_id'] = $workspace ? $workspace->id : null;

        Category::create($data);

        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully');
    }

    public function editCategory($id)
    {
        $workspace = Workspace::current();
        $category = Category::when($workspace, function ($query) use ($workspace) {
                $query->where('workspace_id', $workspace->id);
            })
            ->findOrFail($id);

        return view('admin.edit-category', compact('category'));
    }

    public function updateCategory(Request $request, $id)
    {
        $workspace = Workspace::current();
        $category = Category::when($workspace, function ($query) use ($workspace) {
                $query->where('workspace_id', $workspace->id);
            })
            ->findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug,' . $category->id,
            'description' => 'nullable|string',
        ]);

        $category->update($data);

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully');
    }
}
