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
        'role'=>'user'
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
            'role'=>$user->role,
          ],
        ],200);
      
    }
        return response()->json([
          'status'=>401,
          'message'=>'Invalid credentials',
          
        ],
        401);
}
public function getUser(){
  $user=Auth::user();
 if( $user){;
  return response()->json([
    'status'=>200,
    'mesage'=>'User fetched successfully',
    'data'=>[
      'name'=>$user->name,
      'email'=>$user->email,
    ],
  ],200);
 }
 return response()->json([
  'status'=>401,
  'message'=>'User not authenticate',
 ],401);

}
public function updateUser(Request $request,$id){
  $user=Auth::user();
 if($user->role!='admin'&& $user->id!=$id)
  {
    return response()->json([
      'status'=>'403',
      'message'=>'You cannot update this user.'
    ],403);
  }
  $user=User::find($id);
  if(!$user){
     return response()->json([
            'message' => 'User not found.'
        ], 404);
  }
   $validate=$request->validate([
    'name'=>['nullable','string'],
   ]);
       $user->update($validate);
   return response()->json([
      'status'=>200,
      'message'=>'User updated successfully',
    ],200);
}
public function updateRole(Request $request, $id)
{
    $admin = Auth::user();
    if ($admin->role != 'admin') {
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
    if ($request->role != 'admin' && $request->role != 'manager' && $request->role != 'user') {
        return response()->json([
          'status' => false,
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
            'role' => $user->role,
        ]
    ]);
}
public function updatePassword(Request $request){
  $user=Auth::user();
  if($user){
    $validate=$request->validate([
      'password'=>['required','string'],

    ]);
     $user->update([
            'password' => Hash::make($validate['password']),
        ]);
        
    return response()->json([
      'status'=>200,
      'message'=>'Password updated successfully',
    ],200);
  }
  return response()->json([
    'status'=>401,
    'message'=>'Unauthenticated user',
  ],401);
}
public function updateMobileno(Request $request){
  $user=Auth::user();
  if($user){
    $validate=$request->validate([
      'mobile_no'=>['nullable','string'],
    ]);
    $user->updateorcreate([
      'mobile_no'=>$validate['mobile_no']??null,
    ]);
    return response()->json([
      'status'=>200,
      'message'=>'Mobile number updated successfully',
    ],200);
  }
}
public function deleteUser(Request $request,$id){
  $user=Auth::user();
  if($user->role!='admin'){
    
    return response()->json([
      'status'=>403,
      'message'=>'Only admin have access to delete user',
    ],403);
  }
  $user = User::find($id);
    if (!$user) {
        return response()->json([
          'status' => '404',
          'message' => 'User not found.',
        ], 404);
    }
$user->delete();
  return response()->json([
    'status'=>200,
    'message'=>'User deleted successfully',
  ],200);
}
 public function logout(Request $request){
  $request->user()->currentAccessToken()->delete();
     return response()->json([
      'status'=>200,
      'message'=>'User logout successfully',
     ],200);
 }




}
