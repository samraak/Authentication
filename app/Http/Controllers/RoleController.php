<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
class RoleController extends Controller
{
    public function assignPermission(Request $request,$roleId){
    $user = auth()->user();
    if (!$user->hasPermission('assign-permissions')) {
        return response()->json([
        'status' => 403,
        'message' => 'You do not have permission to assign permissions.'
        ], 403);
    }
    $request->validate([
            'permission_id'=>'required|exists:permissions,id',
        ]);
        $role=Role::findOrfail($roleId);
        $role->assignPermission($request->permission_id);
        return response()->json([
        'message' => 'Permission assigned successfully'
        ]);
    }
}
