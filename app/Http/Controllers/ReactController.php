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
    public function store (ReactStoreRequest $request, $id)
    {
        $data = $request->validated();
        
        DB::beginTransaction();

        try
        {
            $likeCheck = React::where('feed_id', $id)
            ->where('user_id', auth()->user()->id)
            ->exists();

            if($likeCheck)
            {
                return response()->json([
                    'message' => 'Cannot Like Anymore on this feed!',   
                ],403);
            }

            $react = new React;
            $react->user_id = auth()->user()->id;
            $react->feed_id = $id;
            $react->is_liked = $data['is_liked'];
            $react->save();

            DB::commit();

            return response()->json([
                'message' => 'React Succesful Added',
                'data' => new ReactResource($react),
            ], 201);
        }catch(Exception $e){
            DB::rollBack();

            return response()->json([
                'message' => 'Something wrong when added react',
                'data' => 'There is error' . $e,
            ], 500);
        }
    }

    public function index($id)
    {
        try
        {
            $query = React::query();
            $query->where('feed_id', '=', $id);
            $likes = $query->get();
            
            $totalLikes = React::where('feed_id', $id)->count();

            return response()->json([
                'message' => 'Success getted likes of feed ' . $id . ' and got ' .$totalLikes . 'like(s)',
                'data' => ReactResource::collection($likes),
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

    public function destroy($id)
    {
        try
        {
            $query = React::query();
            $query->where('feed_id', $id)->where('user_id', auth()->user()->id)->delete();

            return response()->json([
                'message' => 'Like deleted successfully',
            ], 200);
        }
        catch(Exception $e)
        {
            return response()->json([
                'message' => 'Something wrong when unlike of feed',
                'data' => 'There is error' . $e,
            ], 500);
        }
    }
}
