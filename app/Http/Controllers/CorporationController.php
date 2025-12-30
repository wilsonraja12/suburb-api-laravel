<?php

namespace App\Http\Controllers;

use App\Http\Requests\InstitutionStoreRequest;
use App\Http\Resources\InstitutionResource;
use App\Models\Institution;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CorporationController extends Controller
{
    public function indexInstitutions(Request $request)
    {
        try
        {
            $query = Institution::query();

            $query->orderBy('created_at', 'desc');
  
            if($request->search)
            {
                $query->where('code', 'like', '%' . $request->search . '%')
                ->orWhere('name','like', '%' . $request->search . '%')
                ->orWhere('address','like', '%' . $request->search . '%');
            }

            $institutions = $query->get();

            return response()->json([
                'message' => 'Success Getted Search The Feeds',
                'data' => InstitutionResource::collection($institutions),
            ]);
        }catch (Exception $e){
            return response()->json([
                'message' => 'Something wrong when search institutions',
                'data' => 'There is error' . $e,
            ], 500);
        }
    }

    public function addInstitution(InstitutionStoreRequest $request)
    {
        $data = $request->validated();

        DB::beginTransaction();

        try{
            $institution = new Institution;
            $institution->code = rand(525000, 895000);
            $institution->name = $data['name'];
            $institution->address = $data['address'];
            $institution->save();

            DB::commit();

            return response()->json([
                'message' => 'Just Added Institution!',
                'data' => new InstitutionResource($institution),
            ], 201);
        }catch(Exception $e){
             return response()->json([
                'message' => 'Something Wrong?',
                'error' => $e->getMessage(),
            ]);
        }
    }
}
