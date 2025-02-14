<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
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
        return response()->json($users);
    }

    /**
     * @OA\Post(
     *     path="/api/users",
     *     summary="Create a new user",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             type="object",
     *             properties={
     *                 @OA\Property(property="id", type="integer", ),
     *                 @OA\Property(property="name", type="string", ),
     *                 @OA\Property(property="email", type="string", ),
     *                 @OA\Property(property="email_verified_at", type="string", ),
     *                 @OA\Property(property="password", type="string", ),
     *                 @OA\Property(property="remember_token", type="string", ),
     *                 @OA\Property(property="created_at", type="string", ),
     *                 @OA\Property(property="updated_at", type="string", )
     *             }
     *         )
     *     ),
     *     @OA\Response(response="201", description="Create a new user")
     * )
     */
    public function store(Request $request)
    {
        $user = User::create($request->all());
        return response()->json($user, 201);
    }

    /**
     * @OA\Get(
     *     path="/api/users/{id}",
     *     summary="Get a user by ID",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response="200", description="Get a user by ID")
     * )
     */
    public function show($id)
    {
        $user = User::where('id', $id)->firstOrFail();
        return response()->json($user);
    }

    /**
     * @OA\Put(
     *     path="/api/users/{id}",
     *     summary="Update a user",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             type="object",
     *             properties={
     *                 @OA\Property(property="id", type="integer", ),
     *                 @OA\Property(property="name", type="string", ),
     *                 @OA\Property(property="email", type="string", ),
     *                 @OA\Property(property="email_verified_at", type="string", ),
     *                 @OA\Property(property="password", type="string", ),
     *                 @OA\Property(property="remember_token", type="string", ),
     *                 @OA\Property(property="created_at", type="string", ),
     *                 @OA\Property(property="updated_at", type="string", )
     *             }
     *         )
     *     ),
     *     @OA\Response(response="200", description="Update a user")
     * )
     */
    public function update(Request $request, $id)
    {
        if ($request->has('role_id')) {
            $user = User::where('id', $id)->firstOrFail();
            $user->roles()->sync($request->role_id);
            return response()->json($user->roles, 200);
        }
        $user = User::where('id', $id)->firstOrFail();
        $user->update($request->all());        
        return response()->json($user, 200);
    }

    /**
     * @OA\Delete(
     *     path="/api/users/{id}",
     *     summary="Delete a user",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response="204", description="Delete a user")
     * )
     */
    public function destroy($id)
    {
        $user = User::where('id', $id)->firstOrFail();
        $user->delete();
        return response()->json(null, 204);
    }

    /**
     * @OA\Put(
     *     path="/users/{id}/password",
     *     summary="Atualiza a senha do usuário",
     *     description="Permite que um usuário atualize sua senha. A nova senha deve ter pelo menos 8 caracteres e ser confirmada.",
     *     operationId="updatePassword",
     *     tags={"Usuários"},
     *     security={{"bearerAuth": {}}},
     * 
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID do usuário cujo senha será alterada.",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     * 
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"password", "password_confirmation"},
     *             @OA\Property(
     *                 property="password",
     *                 type="string",
     *                 format="password",
     *                 description="Nova senha do usuário. Deve ter pelo menos 8 caracteres e ser confirmada.",
     *                 example="NovaSenha123!"
     *             ),
     *             @OA\Property(
     *                 property="password_confirmation",
     *                 type="string",
     *                 format="password",
     *                 description="Confirmação da nova senha. Deve corresponder ao campo `password`.",
     *                 example="NovaSenha123!"
     *             )
     *         )
     *     ),
     * 
     *     @OA\Response(
     *         response=200,
     *         description="Senha alterada com sucesso.",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Senha alterada com sucesso.")
     *         )
     *     ),
     * 
     *     @OA\Response(
     *         response=400,
     *         description="Erro de validação dos dados enviados.",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="O campo password é obrigatório."),
     *             @OA\Property(
     *                 property="errors",
     *                 type="object",
     *                 @OA\Property(
     *                     property="password",
     *                     type="array",
     *                     @OA\Items(type="string", example="O campo password deve ter pelo menos 8 caracteres.")
     *                 )
     *             )
     *         )
     *     ),
     * 
     *     @OA\Response(
     *         response=404,
     *         description="Usuário não encontrado.",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Usuário não encontrado.")
     *         )
     *     ),
     * 
     *     @OA\Response(
     *         response=500,
     *         description="Erro interno do servidor.",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Erro ao atualizar a senha. Tente novamente mais tarde.")
     *         )
     *     )
     * )
     */
    public function updatePassword(Request $request, $id)
    {

        $user = User::findOrFail($id);
        $user->password = $request->password;
        $user->save();

        return response()->json(['message' => 'Senha alterada com sucesso.']);
    }

    /**
     * @OA\Get(
     *     path="/api/users/{id}/roles",
     *     summary="Obter os papéis (roles) do usuário",
     *     description="Retorna todos os papéis associados a um usuário específico.",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID do usuário",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Lista de papéis do usuário",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="name", type="string", example="Admin"),
     *                 @OA\Property(property="created_at", type="string", example="2024-02-14 12:00:00"),
     *                 @OA\Property(property="updated_at", type="string", example="2024-02-14 12:00:00")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Usuário não encontrado",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Usuário não encontrado.")
     *         )
     *     )
     * )
     */
    public function getRoles($id)
    {
        // Busca o usuário pelo ID
        $user = User::findOrFail($id);

        // Retorna os roles associados ao usuário
        return response()->json($user->roles);
    }

    /**
     * @OA\Get(
     *     path="/api/users/all",
     *     summary="Get all users with roles and permissions",
     *     description="Retorna todos os usuários junto com suas roles e permissões.",
     *     tags={"Usuários"},
     *     security={{"bearerAuth": {}}},
     *     @OA\Response(
     *         response=200,
     *         description="Lista de usuários com roles e permissões",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="name", type="string", example="João da Silva"),
     *                 @OA\Property(property="email", type="string", example="joao@example.com"),
     *                 @OA\Property(property="roles", type="array", @OA\Items(
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="name", type="string", example="Admin")
     *                 )),
     *                 @OA\Property(property="permissions", type="array", @OA\Items(
     *                     @OA\Property(property="id", type="integer", example=5),
     *                     @OA\Property(property="name", type="string", example="edit_users")
     *                 ))
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Erro interno do servidor",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Erro ao buscar usuários.")
     *         )
     *     )
     * )
     */
    public function getAllUsers()
    {
        try {
            // Obtém todos os usuários com roles e permissões
            $users = User::getAllUsers();
            return response()->json($users, 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao buscar usuários.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

}