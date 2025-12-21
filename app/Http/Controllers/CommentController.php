<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommentStoreRequest;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CommentController extends Controller
{
    public function store(CommentStoreRequest $request, $id)
    {
        $data = $request->validated();

        DB::beginTransaction();

        try
        {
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
}
