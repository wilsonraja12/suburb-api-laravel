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
}
