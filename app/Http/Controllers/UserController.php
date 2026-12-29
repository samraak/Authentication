<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\StoreUserRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
class UserController extends Controller
{
public function getUsers()
{
    $user = Auth::user();
    if (!$user->hasPermission('list-users')) {
        return response()->json([
            'success' => 403,
            'message' => 'Only admin and manager can view users.'
        ], 403);
    }
    $users = User::all();
    return response()->json([
        'success' => 200,
        'message' => 'Users list fetched successfully',
        'data' => $users
    ], 200);
}
public function storeUser(StoreUserRequest $request){
    $user = new User();
    $user->name = $request->name;
    $user->email = $request->email;
    $user->password = Hash::make($request->password);
    $user->role = $request->role;
    $user->save();
     return response()->json([
            'success' => true,
            'message' => 'User saved successfully!',
            'data'=>[
                'id'=>$user->id,
                'name'=>$user->name,
                'email'=>$user->email,
                'role'=>$user->role
            ]       ]);
}
public function updateUser(Request $request,$id){
  $user=Auth::user();
 if(!user->hasPermission('update-user') )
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
    public function deleteUser(Request $request,$id){
  $user=Auth::user();
  if($user->hasPermission('delete-user') ){
    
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

}
