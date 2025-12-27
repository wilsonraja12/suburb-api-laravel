<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterAdminStoreRequest;
use App\Http\Requests\RegisterUserStoreRequest;
use App\Http\Resources\UserResource;
use App\Models\Admin;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('web')->attempt($request->only('email', 'password'))) {

            $user = Auth::guard('web')->user();
            $token = $user->createToken('user_token')->plainTextToken;

            return response()->json([
                'type' => 'user',
                'message' => 'Authorized',
                'data' => [
                    'token' => $token,
                    'user' => new UserResource($user)
                ],
            ]);
        }

        if (Auth::guard('admin')->attempt($request->only('email', 'password'))) {

            $admin = Auth::guard('admin')->user();
            $token = $admin->createToken('admin_token')->plainTextToken;

            return response()->json([
                'type' => 'admin',
                'message' => 'Authorized',
                'data' => [
                    'token' => $token,
                    'user' => new UserResource($admin),
                ],
            ]);
        }

        return response()->json([
            'message' => 'Unauthorized',
        ], 401);
    }
    public function registerUser(RegisterUserStoreRequest $request)
    {
        $data = $request->validated();

        DB::beginTransaction();

        try{
            $user = new User;
            $user->name = $data['name'];
            $user->email = $data['email'];
            $user->password = Hash::make($data['password']);
            $user->save();

            $token = $user->createToken('auth_token')->plainTextToken;

            DB::commit();

            return response()->json([
                'message' => 'Just Registered!',
                'data' => [
                    'token' => $token,
                    'user' => new UserResource($user),
                ]
            ], 201);
        }catch(Exception $e){
             return response()->json([
                'message' => 'Something Wrong?',
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function logout(Request $request)
    {
        try
        {
            $user = Auth::user();
            $user->currentAccessToken()->delete();

            return response()->json([
                'message' => 'Just Logout',
                'data' => null,
            ], 200); 
        } catch (Exception $e){
            return response()->json([
                'message' => 'Something Wrong?',
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function getLatestUser()
    {
        try
        {
            $query = User::query();

            $query->orderBy('created_at', 'desc')->limit(5);

            $users = $query->get();

            return response()->json([
                'message' => 'Success Getted The Latest Users',
                'data' => UserResource::collection($users),
            ]);
        }
        catch (Exception $e)
        {
            return response()->json([
                'message' => 'Something wrong when get the latest users',
                'data' => 'There is error' . $e,
            ], 500);
        }
    }

    public function registerAdmin(RegisterAdminStoreRequest $request)
    {
        $data = $request->validated();

        DB::beginTransaction();

        try{
            $user = new Admin;
            $user->name = $data['name'];
            $user->email = $data['email'];
            $user->role = 'admin';
            $user->password = Hash::make($data['password']);
            $user->institution = $data['institution'];
            $user->department = $data['department'];
            $user->position = $data['position'];
            $user->save();

            $token = $user->createToken('auth_token')->plainTextToken;

            DB::commit();

            return response()->json([
                'message' => 'Just Registered!',
                'data' => [
                    'token' => $token,
                    'user' => new UserResource($user),
                ]
            ], 201);
        }catch(Exception $e){
             return response()->json([
                'message' => 'Something Wrong?',
                'error' => $e->getMessage(),
            ]);
        }
    }
}
