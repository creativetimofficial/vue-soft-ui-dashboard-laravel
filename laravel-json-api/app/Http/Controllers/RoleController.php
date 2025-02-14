<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/v2/roles",
     *     summary="Get all roles",
     *     description="",
     *     @OA\Response(response="200", description="Get all roles")
     * )
     */
    public function index()
    {
        $roles = Role::all();
        return response()->json($roles);
    }

    /**
     * @OA\Post(
     *     path="/api/v2/roles",
     *     summary="Create a new role",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             type="object",
     *             properties={
     *                 @OA\Property(property="id", type="integer", , example=1),
                        @OA\Property(property="name", type="string", description="Nome do grupo ou função, ex: Viewer, Editor, Admin", example="example"),
                        @OA\Property(property="description", type="string", , example="example")
     *             }
     *         )
     *     ),
     *     @OA\Response(response="201", description="Create a new role")
     * )
     */
    public function store(Request $request)
    {
        $role = Role::create($request->all());
        return response()->json($role, 201);
    }

    /**
     * @OA\Get(
     *     path="/api/v2/roles/{id}",
     *     summary="Get a role by ID",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         description="The ID of the role"
     *     ),
     *     @OA\Response(response="200", description="Get a role by ID")
     * )
     */
    public function show($id)
    {
        $role = Role::where('id', $id)->firstOrFail();
        return response()->json($role);
    }

    /**
     * @OA\Put(
     *     path="/api/v2/roles/{id}",
     *     summary="Update a role",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         description="The ID of the role"
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             type="object",
     *             properties={
     *                 @OA\Property(property="id", type="integer", , example=1),
                        @OA\Property(property="name", type="string", description="Nome do grupo ou função, ex: Viewer, Editor, Admin", example="example"),
                        @OA\Property(property="description", type="string", , example="example")
     *             }
     *         )
     *     ),
     *     @OA\Response(response="200", description="Update a role")
     * )
     */
    public function update(Request $request, $id)
    {
        $role = Role::where('id', $id)->firstOrFail();
        $role->update($request->all());
        return response()->json($role, 200);
    }

    /**
     * @OA\Delete(
     *     path="/api/v2/roles/{id}",
     *     summary="Delete a role",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         description="The ID of the role"
     *     ),
     *     @OA\Response(response="204", description="Delete a role")
     * )
     */
    public function destroy($id)
    {
        $role = Role::where('id', $id)->firstOrFail();
        $role->delete();
        return response()->json(null, 204);
    }
}