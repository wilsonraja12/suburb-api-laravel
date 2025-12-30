<?php

namespace App\Http\Controllers;

use App\Http\Requests\DepartmentRequest;
use App\Http\Requests\InstitutionStoreRequest;
use App\Http\Resources\DepartmentResource;
use App\Http\Resources\InstitutionResource;
use App\Models\Department;
use App\Models\Institution;
use App\Models\Position;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DepartmentController extends Controller
{
    public function index(Request $request)
    {
        try
        {
            $query = Department::query();

            $query->orderBy('created_at', 'desc');
  
            if($request->search)
            {
                $query->where('name','like', '%' . $request->search . '%');
            }

            if($request->institution_id)
            {
                $query->where('institution_id',$request->institution_id);
            }
            
            if($request->name)
            {
                $query->where('name',$request->name);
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

    public function detail($code)
    {
        try
        {
            $department = Department::where('code', $code)->firstOrFail();

            return response()->json([
                'message' => 'Department Shown!',
                'data' => new DepartmentResource($department),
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

    public function add(DepartmentRequest $request)
    {
        $data = $request->validated();

        DB::beginTransaction();

        try{
            $department = new Department;
            $department->institution_id = $data['institution_id'];
            $department->name = $data['name'];
            $department->save();

            DB::commit();

            return response()->json([
                'message' => 'Just Added Institution!',
                'data' => new InstitutionResource($department),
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
        $department = Department::where('id', $id)->firstOrFail();

        $department->delete();

        return response()->json([
            'message' => 'Institution deleted successfully',
            'data' => $department
        ]);
    }

    public function update(InstitutionStoreRequest $request, $id)
    {
        $data = $request->validated();

        DB::beginTransaction();

        try {
            $department = Department::where('id', $id)->firstOrFail();

            $department->institution_id = $data['institution_id'];
            $department->name = $data['name'];

            $department->save();

            DB::commit();

            return response()->json([
                'message' => 'Institution Successfully Updated',
                'data' => new InstitutionResource($department),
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
