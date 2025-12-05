<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function assignRoles(Request $request, $userId)
    {
        $request->validate([
            'roles' => 'required|array',
            'roles.*' => 'string|exists:roles,name',
        ]);

        $user = User::findOrFail($userId);
        $user->syncRoles($request->roles);

        return response()->json([
            'status' => true,
            'message' => 'Roles assigned successfully',
            'user' => $user->load('roles'),
        ]);
    }
}
