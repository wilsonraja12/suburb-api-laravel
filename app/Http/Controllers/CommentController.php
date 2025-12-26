<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommentStoreRequest;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Models\Feed;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CommentController extends Controller
{   
    public function detail($id)
    {
        try
        {
            $comment = Comment::where('id', $id)->firstOrFail();

            return response()->json([
                'message' => 'Comment Shown!',
                'data' => new CommentResource($comment),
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
    public function store(CommentStoreRequest $request, $id)
    {
        $data = $request->validated();

        DB::beginTransaction();

        try
        {
            $feedStatus = Feed::where('id', $id)->where('status', 'pending')->where('status', 'archived')->exists();

            if($feedStatus){
                return response()->json([
                    'message' => 'Unable To Comment, Feed not yet publish!',   
                ],403);
            }

            $comment = new Comment;
            $comment->user_id = auth()->user()->id;
            $comment->feed_id = $id;
            $comment->content = $data['content'];
            $comment->save();

            DB::commit();

            return response()->json([
                'message' => 'Comment Succesful Added',
                'data' => new CommentResource($comment),
            ], 201);
        }
        catch(Exception $e)
        {
            DB::rollBack();
            return response()->json([
                'message' => 'Something wrong when added comment',
                'data' => 'There is error' . $e,
            ], 500);
        }
    }

    public function countComments($id)
    {
        try
        {
            $query = Comment::query();
            $query->where('feed_id', '=', $id);
            $comments = $query->get();
            
            $totalComments = Comment::where('feed_id', $id)->where('status', 'published')->count();

            return response()->json([
                'message' => 'Success getted comment of feed ' . $id . ' and got ' .$totalComments . 'comment(s)',
                'total_comments' => $totalComments,
            ]);
        }
        catch(Exception $e)
        {
            return response()->json([
                'message' => 'Something wrong get comment of feed',
                'data' => 'There is error' . $e,
            ], 500);
        }
    }

    public function index($id)
    {
        try
        {
            $query = Comment::query();
            $query->where('feed_id', $id)->where('status', '=', 'published')->orderBy('created_at', 'desc');
            $comments = $query->get();

            $totalComments = Comment::where('feed_id', $id)->count();

            return response()->json([
                'message' => 'Success getted comment of feed ' . $id . ' and got ' .$totalComments . ' comment(s)',
                'data' => CommentResource::collection($comments),
            ]);
        }
        catch(Exception $e)
        {
            return response()->json([
                'message' => 'Something wrong get comment of feed',
                'data' => 'There is error' . $e,
            ], 500);
        }
    }

    public function review(Request $request, $id)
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
            $comment = Comment::where('id', $id)->firstOrFail();

            $comment->status = $request['status'];

            $comment->save();

            DB::commit();

            return response()->json([
                'message' => 'Comment Successfully Updated Status',
                'data' => new CommentResource($comment),
            ], 200);
        }
        catch (Exception $e) 
        {
            DB::rollBack();

            return response()->json([
                'message' => 'Something wrong when updating status comment',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function comments(Request $request)
    {
        try{
            $query = Comment::query();

            $query->orderBy('created_at', 'desc');

            if($request->search)
            {
                $query->where('content','like', '%' . $request->search . '%');
            }

            if($request->status)
            {
                $query->where('status', $request->status);
            }

            $comments = $query->get();

            return response()->json([
                'message' => 'Success Getted Search The Comments',
                'data' => CommentResource::collection($comments),
            ]);
        }catch (Exception $e){
            return response()->json([
                'message' => 'Something wrong when search comments',
                'data' => 'There is error' . $e,
            ], 500);
        }
    }

    public function approveComment(string $id): JsonResponse
    {
        $comment = Comment::where('id', $id)->firstOrFail();

        $comment->update([
            'status' => 'published'
        ]);

        return response()->json([
            'message' => 'Comment approved successfully',
            'data' => $comment
        ]);
    }

    public function rejectComment(string $id): JsonResponse
    {
        $comment = Comment::where('id', $id)->firstOrFail();

        $comment->update([
            'status' => 'archived'
        ]);

        return response()->json([
            'message' => 'Comment rejected successfully',
            'data' => $comment
        ]);
    }

}
