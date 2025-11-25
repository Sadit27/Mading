<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Like;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function toggle(Artikel $artikel)
    {
        $user = auth()->user();
        
        $existingLike = Like::where('artikel_id', $artikel->id)
                           ->where('user_id', $user->id)
                           ->first();

        if ($existingLike) {
            $existingLike->delete();
            $liked = false;
        } else {
            Like::create([
                'artikel_id' => $artikel->id,
                'user_id' => $user->id
            ]);
            $liked = true;
        }

        return response()->json([
            'liked' => $liked,
            'count' => $artikel->likesCount()
        ]);
    }
}