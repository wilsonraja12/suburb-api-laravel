<?php

namespace App\Http\Controllers;

use App\Http\Requests\FeedStoreRequest;
use App\Http\Resources\FeedResource;
use App\Models\Feed;
use App\Models\User;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FeedController extends Controller
{
    public function store(FeedStoreRequest $request)
    {
        $data = $request->validated();

        DB::beginTransaction();

        try
        {
            for ($i = 1; $i <= 5; $i++) {
                if ($request->hasFile("media_$i")) {
                    $data["media_$i"] = $request
                        ->file("media_$i")
                        ->store('feeds/media', 'public');
                } else {
                    $data["media_$i"] = null;
                }
            }

            $feed = new Feed;
            $feed->user_id = auth()->user()->id;
            $feed->code = rand(10000, 150000);
            $feed->content = $data['content'];
            $feed->media_1 = $data['media_1'];
            $feed->media_2 = $data['media_2'];
            $feed->media_3 = $data['media_3'];
            $feed->media_4 = $data['media_4'];
            $feed->media_5 = $data['media_5'];
            $feed->target_institution = $data['target_institution'];
            $feed->target_department = $data['target_department'];
            $feed->save();

            DB::commit();

            return response()->json([
                'message' => 'Feed Succesful Added',
                'data' => new FeedResource($feed),
            ], 201);
        }catch(Exception $e){
            DB::rollBack();

            return response()->json([
                'message' => 'Something wrong when added feed',
                'data' => 'There is error' . $e,
            ], 500);
        }
    }

    public function index(Request $request)
    {
        try{
            $query = Feed::query();

            $query->orderBy('created_at', 'desc')->where('status', '=', 'published');

            if($request->search)
            {
                $query->where('code', 'like', '%' . $request->search . '%')
                ->orWhere('content','like', '%' . $request->search . '%');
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
    public function indexBit()
    {
        try{
            $query = Feed::query();

            $query->where('status', 'published');

            $feeds = $query->inRandomOrder()->limit(2)->get();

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

    public function getFeedUser(Request $request)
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

    public function detail($code)
    {
        try
        {
            $feed = Feed::with([
                'user',
                'comments.user'
            ])->where('code', $code)->firstOrFail();

            return response()->json([
                'message' => 'Feed Shown!',
                'data' => new FeedResource($feed),
            ], 200);
        }
        catch (Exception $e)
        {
            return response()->json([
                'message' => "Something went wrong?",
                'data' => $e->getMessage(),
            ],500);
        }
    }

    public function review(Request $request, $code)
    {
        if(auth()->user()->role !== 'admin')
        {
            return response()->json([
                'message' => 'Unable To Access, You are not authorized!',   
            ],403);
        }

        DB::beginTransaction();

        try
        {
            $feed = Feed::where('code', $code)->firstOrFail();

            $feed->status = $request['status'];

            $feed->save();

            DB::commit();

            return response()->json([
                'message' => 'Feed Successfully Updated Status',
                'data' => new FeedResource($feed),
            ], 200);
        }
        catch (Exception $e) 
        {
            DB::rollBack();

            return response()->json([
                'message' => 'Something wrong when updating status feed',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function feeds(Request $request)
    {
        try{
            $query = Feed::query();

            $query->orderBy('created_at', 'desc');

            if($request->search)
            {
                $query->where('code', 'like', '%' . $request->search . '%')
                ->orWhere('content','like', '%' . $request->search . '%');
            }

            if($request->target_department)
            {
                $query->where('target_department', $request->target_department);
            }

            if($request->status)
            {
                $query->where('status', $request->status);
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

    public function approveFeed(string $code): JsonResponse
    {
        $feed = Feed::where('code', $code)->firstOrFail();

        $feed->update([
            'status' => 'published'
        ]);

        return response()->json([
            'message' => 'Feed approved successfully',
            'data' => $feed
        ]);
    }

    public function rejectFeed(string $code): JsonResponse
    {
        $feed = Feed::where('code', $code)->firstOrFail();

        $feed->update([
            'status' => 'archived'
        ]);

        return response()->json([
            'message' => 'Feed rejected successfully',
            'data' => $feed
        ]);
    }

    public function feedsInstitution(Request $request)
    {
        try{
            $query = Feed::query();

            $query->orderBy('created_at', 'desc')->where('target_institution', auth()->user()->institution);

            if($request->search)
            {
                $query->where('code', 'like', '%' . $request->search . '%')
                ->orWhere('content','like', '%' . $request->search . '%');
            }

            if($request->target_department)
            {
                $query->where('target_department', $request->target_department);
            }

            if($request->status)
            {
                $query->where('status', $request->status);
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

    public function update(FeedStoreRequest $request, $code)
    {
        $data = $request->validated();

        DB::beginTransaction();

        try {
            $feed = Feed::where('code', $code)->firstOrFail();

            $feed->content = $data['content'];
            $feed->target_institution = $data['target_institution'];
            $feed->target_department = $data['target_department'];

            $feed->save();

            DB::commit();

            return response()->json([
                'message' => 'Feed Successfully Updated',
                'data' => new FeedResource($feed),
            ], 200);

        } catch (Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Something wrong when updating feed',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
