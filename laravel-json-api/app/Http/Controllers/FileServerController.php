<?php

namespace App\Http\Controllers;

use App\Models\RastreabilidadesFile;
use Illuminate\Http\Request;

class FileServerController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/files",
     *     summary="Get all files",
     *     description="Retrieve a list of all files associated with rastreabilidades.",
     *     @OA\Response(response="200", description="List of files")
     * )
     */
    public function index()
    {
        $files = RastreabilidadesFile::all();
        return response()->json($files);
    }

    /**
     * @OA\Post(
     *     path="/api/files",
     *     summary="Upload a new file",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             type="object",
     *             properties={
     *                 @OA\Property(property="rastreabilidade_id", type="integer"),
     *                 @OA\Property(property="type", type="string", enum={"projeto", "teste", "manutencao", "documentos"}),
     *                 @OA\Property(property="friendly_name", type="string"),
     *                 @OA\Property(property="file", type="string", format="binary")
     *             }
     *         )
     *     ),
     *     @OA\Response(response="201", description="File uploaded successfully")
     * )
     */
    public function store(Request $request)
    {
        $this->authorize('create', RastreabilidadesFile::class);
        
        $validated = $request->validate([
            'rastreabilidade_id' => 'required|integer|exists:rastreabilidades,id',
            'type' => 'required|in:projeto,teste,manutencao,documentos',
            'friendly_name' => 'required|string|max:255',
            'file' => 'required|file',
        ]);

        $file = $request->file('file');
        $filename = uniqid() . '_' . $file->getClientOriginalName();
        $file->storeAs('rastreabilidades/' . $validated['rastreabilidade_id'] . '/' . $validated['type'], $filename, 'public');

        $fileRecord = RastreabilidadesFile::create([
            'rastreabilidade_id' => $validated['rastreabilidade_id'],
            'type' => $validated['type'],
            'filename' => $filename,
            'friendly_name' => $validated['friendly_name'],
        ]);

        return response()->json($fileRecord, 201);
    }

    /**
     * @OA\Get(
     *     path="/api/files/{id}",
     *     summary="Get file details",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response="200", description="File details retrieved")
     * )
     */
    public function show($id)
    {
        $file = RastreabilidadesFile::findOrFail($id);
        return response()->json($file);
    }

    /**
     * @OA\Put(
     *     path="/api/files/{id}",
     *     summary="Update a file's metadata",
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
     *                 @OA\Property(property="friendly_name", type="string")
     *             }
     *         )
     *     ),
     *     @OA\Response(response="200", description="File metadata updated")
     * )
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'friendly_name' => 'required|string|max:255',
        ]);

        $file = RastreabilidadesFile::findOrFail($id);
        $file->update($validated);

        return response()->json($file, 200);
    }

    /**
     * @OA\Delete(
     *     path="/api/files/{id}",
     *     summary="Delete a file",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response="204", description="File deleted successfully")
     * )
     */
    public function destroy($id)
    {       
        $file = RastreabilidadesFile::findOrFail($id);

        $this->authorize('delete', $file);

        $filePath = 'rastreabilidades/' . $file->rastreabilidade_id . '/' . $file->type . '/' . $file->filename;

        if (\Storage::disk('public')->exists($filePath)) {
            \Storage::disk('public')->delete($filePath);
        }

        $file->delete();

        return response()->json(null, 204);
    }

    /**
     * @OA\Get(
     *     path="/api/files/rastreabilidade/{rastreabilidade_id}",
     *     summary="Get files by rastreabilidade ID",
     *     @OA\Parameter(
     *         name="rastreabilidade_id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response="200", description="List of files for the specified rastreabilidade")
     * )
     */
    public function getFilesByRastreabilidade($rastreabilidade_id)
    {
        $files = RastreabilidadesFile::where('rastreabilidade_id', $rastreabilidade_id)->get();

        if ($files->isEmpty()) {
            return response()->json(['message' => 'No files found for this rastreabilidade.'], 404);
        }

        return response()->json($files, 200);
    }

    /**
     * @OA\Get(
     *     path="/api/files/download/{id}",
     *     summary="Download a file by ID",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response="200", description="File downloaded successfully"),
     *     @OA\Response(response="404", description="File not found")
     * )
     */
    public function download($id)
    {
        $file = RastreabilidadesFile::findOrFail($id);
        $filePath = 'rastreabilidades/' . $file->rastreabilidade_id . '/' . $file->type . '/' . $file->filename;

        if (!\Storage::disk('public')->exists($filePath)) {
            return response()->json(['message' => 'File not found.'], 404);
        }

        return response()->download(storage_path('app/public/' . $filePath), $file->friendly_name);
    }
    /**
     * @OA\Post(
     *     path="/api/files/upload",
     *     summary="Upload a file and associate it with a rastreabilidade",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             type="object",
     *             properties={
     *                 @OA\Property(property="rastreabilidade_id", type="integer"),
     *                 @OA\Property(property="type", type="string"),
     *                 @OA\Property(property="friendly_name", type="string"),
     *             }
     *         ),
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"file", "rastreabilidade_id", "type"},
     *                 properties={
     *                     @OA\Property(property="file", type="string", format="binary"),
     *                     @OA\Property(property="rastreabilidade_id", type="integer"),
     *                     @OA\Property(property="type", type="string"),
     *                     @OA\Property(property="friendly_name", type="string"),
     *                 }
     *             )
     *         )
     *     ),
     *     @OA\Response(response="200", description="File uploaded successfully"),
     *     @OA\Response(response="400", description="Validation error"),
     *     @OA\Response(response="500", description="Server error")
     * )
     */

    public function upload(Request $request)
    {
        $this->authorize('create', RastreabilidadesFile::class);

        $request->validate([
            'rastreabilidade_id' => 'required|integer|exists:rastreabilidades,id',
            'type' => 'required|string|in:projeto,teste,manutencao,documentos',
            'file' => 'required|file|max:24576',
            'friendly_name' => 'nullable|string|max:255',
        ]);

        $file = $request->file('file');
        $rastreabilidadeId = $request->rastreabilidade_id;
        $type = $request->type;

        // Generate a unique filename
        $filename = uniqid() . '.' . $file->getClientOriginalExtension();

        // Define storage path
        $path = "rastreabilidades/{$rastreabilidadeId}/{$type}";

        // Save file to the disk
        $file->storeAs($path, $filename, 'public');

        // Save file metadata to the database
        $fileRecord = RastreabilidadesFile::create([
            'rastreabilidade_id' => $rastreabilidadeId,
            'type' => $type,
            'filename' => $filename,
            'friendly_name' => $request->input('friendly_name', $file->getClientOriginalName()),
        ]);

        return response()->json([
            'message' => 'File uploaded successfully',
            'file' => $fileRecord,
        ], 200);
    }

    public function downloadFile($rastreabilidade_id, $type, $filename, $frendly_name)
    {
        $path = "rastreabilidades/{$rastreabilidade_id}/{$type}/{$filename}";


        // Retorna o caminho absoluto do arquivo no servidor
        $filePath = storage_path("/app/public/{$path}");

        // Verifica se o arquivo existe
        if (!\Storage::disk('public')->exists($path)) {
            return response()->json(['message' => 'File not found.'], 404);
        }

        // Força o download do arquivo
        return response()->download($filePath, $frendly_name);
    }

    /**
     * @OA\Get(
     *     path="/api/files/rastreabilidades-with-files",
     *     summary="Get rastreabilidade IDs that have files of specific types in filesystem",
     *     @OA\Parameter(
     *         name="types[]",
     *         in="query",
     *         required=true,
     *         description="Array of file types to check (projeto, teste, manutencao, documentos)",
     *         @OA\Schema(type="array", @OA\Items(type="string"))
     *     ),
     *     @OA\Response(response="200", description="List of rastreabilidade IDs with files")
     * )
     */
    public function getRastreabilidadesWithFiles(Request $request)
    {
        $types = $request->query('types', []);
        
        if (empty($types) || !is_array($types)) {
            return response()->json(['rastreabilidade_ids' => []], 200);
        }

        $rastreabilidadeIds = [];
        $storagePath = storage_path('app/public/rastreabilidades');

        // Verificar se o diretório existe
        if (!is_dir($storagePath)) {
            return response()->json(['rastreabilidade_ids' => []], 200);
        }

        // Listar todos os diretórios de rastreabilidades
        $rastreabilidadeDirs = scandir($storagePath);

        foreach ($rastreabilidadeDirs as $rastreabilidadeId) {
            // Ignorar . e ..
            if ($rastreabilidadeId === '.' || $rastreabilidadeId === '..') {
                continue;
            }

            $rastreabilidadePath = $storagePath . '/' . $rastreabilidadeId;

            // Verificar se é um diretório
            if (!is_dir($rastreabilidadePath)) {
                continue;
            }

            // Verificar se possui arquivos dos tipos solicitados
            foreach ($types as $type) {
                $typePath = $rastreabilidadePath . '/' . $type;
                
                if (is_dir($typePath)) {
                    $files = scandir($typePath);
                    
                    // Verificar se há arquivos (mais do que . e ..)
                    if (count($files) > 2) {
                        $rastreabilidadeIds[] = (int)$rastreabilidadeId;
                        break; // Já encontrou arquivo deste tipo, pode parar
                    }
                }
            }
        }

        return response()->json([
            'rastreabilidade_ids' => array_unique($rastreabilidadeIds)
        ], 200);
    }

}
