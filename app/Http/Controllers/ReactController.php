<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReactStoreRequest;
use App\Http\Resources\FeedResource;
use App\Http\Resources\ReactResource;
use App\Models\Feed;
use App\Models\React;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReactController extends Controller
{
    public function toggleLike($id)
    {
        $userId = auth()->user()->id;

        $react = React::where('feed_id', $id)
            ->where('user_id', $userId)
            ->first();

        if ($react) {
            $react->delete();
            return response()->json(['message' => 'Unliked']);
        }

        React::create([
            'feed_id' => $id,
            'user_id' => $userId,
            'is_liked' => true
        ]);

        return response()->json(['message' => 'Liked']);
    }
    
    public function getByUser($id)
    {
        try
        {
            $userId = auth()->user()->id;

            $isLiked = React::where('feed_id', $id)->where('user_id', $userId)->exists();
            
            $totalLikes = React::where('feed_id', $id)->count();

            return response()->json([
                'message' => 'Success getted like user: id ' . auth()->user()->id . ' and got ' .$totalLikes . 'like(s)',
                'total_react' => $totalLikes,
                'is_liked' => $isLiked,
            ]);
        }
        catch(Exception $e)
        {
            return response()->json([
                'message' => 'Something wrong get like of feed',
                'data' => 'There is error' . $e,
            ], 500);
        }
    }

    public function index($id)
    {
        try
        {
            $query = React::query();
            $query->where('feed_id', '=', $id)->count();
            $likes = $query->get();

            $totalLikes = React::where('feed_id', $id)->count();

            return response()->json([
                'total_react' => $totalLikes
            ]);
        }
        catch(Exception $e)
        {
            return response()->json([
                'message' => 'Something wrong get like of feed',
                'data' => 'There is error' . $e,
            ], 500);
        }
    }
}
