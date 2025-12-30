<?php

namespace App\Http\Controllers;

use App\Http\Requests\InstitutionStoreRequest;
use App\Http\Resources\DepartmentResource;
use App\Http\Resources\InstitutionResource;
use App\Models\Department;
use App\Models\Institution;
use App\Models\Position;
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
                'message' => 'Success Getted Search The Institutions',
                'data' => InstitutionResource::collection($institutions),
            ]);
        }catch (Exception $e){
            return response()->json([
                'message' => 'Something wrong when search institutions',
                'data' => 'There is error' . $e,
            ], 500);
        }
    }
    public function indexDepartments(Request $request)
    {
        try
        {
            $query = Department::query();

            $query->orderBy('created_at', 'desc');
  
            if($request->search)
            {
                $query->where('name','like', '%' . $request->search . '%');
            }

            $departments = $query->get();

            return response()->json([
                'message' => 'Success Getted Search The Departments',
                'data' => DepartmentResource::collection($departments),
            ]);
        }catch (Exception $e){
            return response()->json([
                'message' => 'Something wrong when search departments',
                'data' => 'There is error' . $e,
            ], 500);
        }
    }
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

            $positions = $query->get();

            return response()->json([
                'message' => 'Success Getted Search The Positions',
                'data' => InstitutionResource::collection($positions),
            ]);
        }catch (Exception $e){
            return response()->json([
                'message' => 'Something wrong when search positions',
                'data' => 'There is error' . $e,
            ], 500);
        }
    }

    public function detailInstitution($code)
    {
        try
        {
            $institution = Institution::where('code', $code)->firstOrFail();

            return response()->json([
                'message' => 'Institution Shown!',
                'data' => new InstitutionResource($institution),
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

    public function deleteInstitution($code)
    {
        $institution = Institution::where('code', $code)->firstOrFail();

        $institution->delete();

        return response()->json([
            'message' => 'Institution deleted successfully',
            'data' => $institution
        ]);
    }

    public function updateInstitution(InstitutionStoreRequest $request, $code)
    {
        $data = $request->validated();

        DB::beginTransaction();

        try {
            $institution = Institution::where('code', $code)->firstOrFail();

            $institution->name = $data['name'];
            $institution->address = $data['address'];

            $institution->save();

            DB::commit();

            return response()->json([
                'message' => 'Institution Successfully Updated',
                'data' => new InstitutionResource($institution),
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
