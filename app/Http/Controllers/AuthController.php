<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
class AuthController extends Controller
{
   public function register(RegisterRequest $request)
   {
    $validate=$request->validated();
    $user=User::create([
        'name'=>$validate['name'],
        'email'=>$validate['email'],
        'password'=>Hash::make($validate['password']),
         'role_id'=>3
    ]    
    );
    $token = $user->createToken('auth_token')->plainTextToken;
    return response()->json([
      'status'=>200,
      'message'=>'User registered successfully',
     'data'=>[
        'id'=>$user->id,
        'name'=>$user->name,
        'email'=>$user->email,
        'role_id'=>$user->role_id
      ],
    ],200);
   }

 public function dologin(LoginRequest $request)
{
    if (Auth::attempt($request->validated())) {
        $user=Auth::user();
         $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
          'status'=>200,
          'message' => $user->name . ' (' . $user->email . ') logged in successfully.',
          'data'=>[
            'name'=>$user->name,
            'email'=>$user->email,
            'token'=>$token,
            'role_id'=>$user->role_id,
          ],
        ],200);
      
    }
        return response()->json([
          'status'=>401,
          'message'=>'Invalid credentials',
          
        ],
        401);
}

 

public function updateRole(Request $request, $id)
{
    $admin = Auth::user();
    if (!$admin->hasPermission('update-role')) {
        return response()->json([
          'status' => '403',
          'message' => 'Only admin can update user roles.',
        ], 403);
    }
    $user = User::find($id);
    if (!$user) {
        return response()->json([
          'status' => '404',
          'message' => 'User not found.',
        ], 404);
    }
    $role=Role::findOrfail($role_id);
    if (!$role) {
        return response()->json([
          'status' => 400,
          'message' => 'Invalid role.'
        ], 400);
    }
    $user->role = $request->role;
    $user->save();
    return response()->json([
        'status' => true,
        'message' => 'Role updated successfully.',
        'data' => [
          'id'=>$user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role_id' => $user->role_id,
        ]
    ]);
}
public function updatePassword(Request $request){
  $user=Auth::user();
   if (!$user->hasPermission('update-password')) {
        return response()->json([
          'status' => '403',
          'message' => 'Only admin can update user roles.',
        ], 403);
    }
  if($user){
    $validate=$request->validate([
      'current_password'=>['required'],
      'password'=>['required','string','min:8'],

    ]);
    if (!Hash::check($request->current_password, $user->password)){
      return response()->json([
        'status'=>'422',
        'message'=>'Current Password is incorrect.Please Try again.',
      ],422);
    }
     $user->update([
            'password' => Hash::make($validate['password']),
        ]);
        
    return response()->json([
      'status'=>200,
      'message'=>'Password updated successfully',
    ],200);
  }
}


 public function logout(Request $request){
  $request->user()->currentAccessToken()->delete();
     return response()->json([
      'status'=>200,
      'message'=>'User logout successfully',
     ],200);
 }




}
