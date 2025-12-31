<?php

namespace App\Http\Controllers;

use App\Http\Resources\PositionResource;
use App\Models\Position;
use Exception;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    public function indexPositions(Request $request)
    {
        try
        {
            $query = Position::query();

            $query->orderBy('created_at', 'desc');
  
            if($request->search)
            {
                $query->where('name', 'like', '%' . $request->search . '%');
            }

            if($request->department_id)
            {
                $query->where('department_id',$request->department_id);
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
}
