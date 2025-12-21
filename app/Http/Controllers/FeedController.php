<?php

namespace App\Http\Controllers;

use App\Http\Requests\FeedStoreRequest;
use App\Http\Resources\FeedResource;
use App\Models\Feed;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FeedController extends Controller
{
    public function store(FeedStoreRequest $request)
    {
        $data = $request->validated();

        DB::beginTransaction();

        
    }

    public function index(Request $request)
    {
        try{
            $query = Feed::query();

            $query->orderBy('created_at', 'desc');

            if($request->search)
            {
                $query->where('code', 'like', '%' . $request->search . '%')
                ->orWhere('content','like', '%' . $request->search . '%');
            }

            if($request->status)
            {
                $query->where('status', $request->status);
            }

            if(auth()->user()->role == 'user')
            {
                $query->where('user_id', auth()->user()->id);
            }

            $feeds = $query->get();

            return response()->json([
                'message' => 'Success Getted Search The Feeds',
                'data' => FeedResource::collection($feeds),
            ]);
        }catch (Exception $e){
            return response()->json([
                'message' => 'Something wrong when search feed',
                'data' => 'There is error' . $e,
            ], 500);
        }
    }
}
