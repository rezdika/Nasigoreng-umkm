<?php

namespace App\Http\Controllers;

use App\Models\UserFavorite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function toggle(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Login required']);
        }

        $productId = $request->product_id;
        $userId = Auth::id();

        $favorite = UserFavorite::where('user_id', $userId)
                               ->where('product_id', $productId)
                               ->first();

        if ($favorite) {
            $favorite->delete();
            return response()->json(['success' => true, 'action' => 'removed']);
        } else {
            UserFavorite::create([
                'user_id' => $userId,
                'product_id' => $productId
            ]);
            return response()->json(['success' => true, 'action' => 'added']);
        }
    }

    public function getUserFavorites()
    {
        if (!Auth::check()) {
            return response()->json([]);
        }

        $favorites = UserFavorite::where('user_id', Auth::id())
                                ->pluck('product_id')
                                ->toArray();

        return response()->json($favorites);
    }
}