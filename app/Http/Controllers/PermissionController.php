<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StorePermissionRequest;

class PermissionController extends Controller
{ 
    public function getPermissions(){
         $user = Auth::user();
  if ($user->hasPermission('view-permission')) {
    return response()->json([
        'success' => 403,
        'message' => 'Only admin and manager can view permissions.'
    ], 403);
}
$permissions = Permission::all();
    return response()->json([
        'success' => 200,
        'message' => 'Permissions list fetched successfully',
        'data' => $permissions
    ], 200);
    }
   public function storePermission(storePermissionRequest $request) {
    
   $permission=Permission::create([
'permission_name' => $request->permission_name,
    ]);
    return response()->json([
'status'=>'200',
'message'=>'permission created successfully',
'data'=>$permission,
    ],200);
   }
 public function updatePermission(Request $request,$id){
    $user=Auth::user();
 if($user->hasPermission('update-permission') )
  {
    return response()->json([
      'status'=>'403',
      'message'=>'You cannot update permissions only admin can.'
    ],403);
  }
  $permission=Permission::find($id);
  if(!$permission){
     return response()->json([
            'message' => 'Permission not found.'
        ], 404);
  }
   $validate=$request->validate([
    'permission_name'=>['nullable','string'],
   ]);
       $permission->update($validate);
   return response()->json([
      'status'=>200,
      'message'=>'Permission updated successfully',
    ],200);
 }
 public function deletePermission(Request $request,$id){
    $user=Auth::user();
  if($user->role_id != 1 ){
    
    return response()->json([
      'status'=>403,
      'message'=>'Only admin have access to delete permission',
    ],403);
  }
 $permission = Permission::find($id);
    if (!$permission) {
        return response()->json([
          'status' => '404',
          'message' => 'Permission not found.',
        ], 404);
    }
$permission->delete();
  return response()->json([
    'status'=>200,
    'message'=>'Permission deleted successfully',
  ],200);
}
 }

