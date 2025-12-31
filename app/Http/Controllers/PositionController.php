<?php

namespace App\Http\Controllers;

use App\Http\Requests\PositionStoreRequest;
use App\Http\Resources\PositionResource;
use App\Models\Position;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PositionController extends Controller
{
    public function index(Request $request)
    {
        try
        {
            $query = Position::query();

            $query->orderBy('created_at', 'desc');
  
            if($request->search)
            {
                $query->where('name', 'like', '%' . $request->search . '%');
            }

            if($request->institution_id)
            {
                $query->where('institution_id',$request->institution_id);
            }

            if($request->department_name)
            {
                $query->whereHas('department', function ($q) use ($request) {
                    $q->where('name', $request->department_name);
                });
            }

            if($request->name)
            {
                $query->where('name',$request->name);
            }

            $positions = $query->get();

            return response()->json([
                'message' => 'Success Getted Search The Positions',
                'data' => PositionResource::collection($positions),
            ]);
        }catch (Exception $e){
            return response()->json([
                'message' => 'Something wrong when search positions',
                'data' => 'There is error' . $e,
            ], 500);
        }
    }

    public function detail($id)
    {
        try
        {
            $position = Position::where('id', $id)->firstOrFail();

            return response()->json([
                'message' => 'Positions Shown!',
                'data' => new PositionResource($position),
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

    public function add(PositionStoreRequest $request)
    {
        $data = $request->validated();

        DB::beginTransaction();

        try{
            $position = new Position;
            $position->institution_id = $data['institution_id'];
            $position->department_id = $data['department_id'];
            $position->name = $data['name'];
            $position->save();

            DB::commit();

            return response()->json([
                'message' => 'Just Added Institution!',
                'data' => new PositionResource($position),
            ], 201);
        }catch(Exception $e){
             return response()->json([
                'message' => 'Something Wrong?',
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function delete($id)
    {
        $position = Position::where('id', $id)->firstOrFail();

        $position->delete();

        return response()->json([
            'message' => 'Institution deleted successfully',
            'data' => $position
        ]);
    }

    public function update(PositionStoreRequest $request, $id)
    {
        $data = $request->validated();

        DB::beginTransaction();

        try {
            $position = Position::where('id', $id)->firstOrFail();

            $position->institution_id = $data['institution_id'];
            $position->department_id = $data['department_id'];
            $position->name = $data['name'];

            $position->save();

            DB::commit();

            return response()->json([
                'message' => 'Institution Successfully Updated',
                'data' => new PositionResource($position),
            ], 200);

        } catch (Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Something wrong when updating institution',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
