<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\User;
use Illuminate\Http\Request;

class CustonUserControler extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/users",
     *     summary="Get all users",
     *     description="",
     *     @OA\Response(response="200", description="Get all users")
     * )
     */
    public function index()
    {
        $users = User::all();
        $permissions = Permission::all();
        foreach ($users as $user) {
            $user->makeHidden(['password', 'token']);
        }
        return response()->json($users);
    }
    
    public function show($id)
    {
        $user = User::where('id', $id)->firstOrFail();
        $user->makeHidden(['password', 'token']);
        return response()->json($user);
    }

}