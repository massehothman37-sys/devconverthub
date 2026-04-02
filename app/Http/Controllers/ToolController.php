<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Workspace;
use App\Models\Favorite;

class ToolController extends Controller
{
    public function show($slug)
    {
        $workspace = Workspace::current();

        $tool = \App\Models\Tool::where('slug', $slug)
            ->when($workspace, function ($query) use ($workspace) {
                $query->where('workspace_id', $workspace->id);
            })
            ->where('is_active', true)
            ->firstOrFail();
        $relatedTools = \App\Models\Tool::where('category_id', $tool->category_id)
            ->where('id', '!=', $tool->id)
            ->limit(4)
            ->get();

        return view('tools.show', compact('tool', 'relatedTools'));
    }

    public function convert(Request $request, $slug, \App\Services\ToolService $toolService)
    {
        $workspace = Workspace::current();

        $tool = \App\Models\Tool::where('slug', $slug)
            ->when($workspace, function ($query) use ($workspace) {
                $query->where('workspace_id', $workspace->id);
            })
            ->where('is_active', true)
            ->firstOrFail();
        $input = $request->input('input_data');

        try {
            $output = $toolService->process($slug, $input);
            $tool->increment('uses_count');
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }

        return response()->json(['output' => $output]);
    }
}
