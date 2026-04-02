<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Tool;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function toggle($toolId)
    {
        $user = Auth::user();
        $tool = Tool::findOrFail($toolId);

        $favorite = Favorite::where('user_id', $user->id)
            ->where('tool_id', $tool->id)
            ->first();

        if ($favorite) {
            $favorite->delete();
            $isFavorite = false;
        } else {
            Favorite::create([
                'user_id' => $user->id,
                'tool_id' => $tool->id,
            ]);
            $isFavorite = true;
        }

        return response()->json(['favorite' => $isFavorite]);
    }
}

