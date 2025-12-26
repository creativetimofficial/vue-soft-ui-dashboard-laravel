<?php
use App\Http\Controllers\RastreabilidadesDraftController;
use App\Http\Controllers\RastreabilidadesLogController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RastreabilidadeController;
use App\Http\Controllers\RastreabilidaeFriendlyController;
use App\Http\Controllers\CustomClienteController;
use App\Http\Controllers\CustomProdutoController;
use App\Http\Controllers\CustomRastreabilidadeController;
use App\Http\Controllers\CustomRastreabilidadesDraftController;
use App\Http\Controllers\RoleController;

use Illuminate\Support\Facades\Route;
use LaravelJsonApi\Laravel\Routing\ResourceRegistrar;
use App\Http\Controllers\Api\V2\Auth\LoginController;
use App\Http\Controllers\Api\V2\Auth\LogoutController;
use App\Http\Controllers\Api\V2\Auth\RegisterController;
use App\Http\Controllers\Api\V2\Auth\ForgotPasswordController;
use App\Http\Controllers\Api\V2\Auth\ResetPasswordController;
use App\Http\Controllers\Api\V2\MeController;
use LaravelJsonApi\Laravel\Facades\JsonApiRoute;
use LaravelJsonApi\Laravel\Http\Controllers\JsonApiController;
use App\Http\Controllers\CustonUserControler;
use App\Http\Controllers\FileServerController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::prefix('v2')->middleware('json.api')->group(function () {
    Route::post('/login', LoginController::class)->name('login');
    Route::post('/logout', LogoutController::class)->middleware('auth:api');
    Route::post('/register', RegisterController::class);
    Route::post('/password-forgot', ForgotPasswordController::class);
    Route::post('/password-reset', ResetPasswordController::class)->name('password.reset');

            });

JsonApiRoute::server('v2')->prefix('v2')->resources(function (ResourceRegistrar $server) {
    $server->resource('users', JsonApiController::class);
    Route::get('me', [MeController::class, 'readProfile']);
    Route::patch('me', [MeController::class, 'updateProfile']);
});

Route::apiResource('v2/clientes', ClienteController::class);
Route::get('v2/rastreabilidades/next-numero-serie', [RastreabilidadeController::class, 'getNextNumeroSerie']);
Route::apiResource('v2/rastreabilidades', RastreabilidadeController::class)->middleware('validate.rastreabilidade');
Route::apiResource('v2/rastreabilidades_drafts', RastreabilidadesDraftController::class);
Route::apiResource('v2/produtos', ProdutoController::class);
Route::apiResource('v2/usuarios', controller: CustonUserControler::class);
Route::apiResource('v2/user_manager', UserController::class)->middleware('auth:api');
Route::apiResource('v2/rastreabilidades_logs', RastreabilidadesLogController::class);
Route::apiResource('v2/files', FileServerController::class)->middleware('auth:api');
Route::apiResource('v2/roles', RoleController::class);

Route::get('v2/rastreabilidade_friendly', [RastreabilidaeFriendlyController::class, 'index']);
Route::get('v2/rastreabilidade_export', [RastreabilidaeFriendlyController::class, 'export']);

Route::get('v2/busca/cliente', [CustomClienteController::class, 'buscar']);
Route::get('v2/busca/produto', [CustomProdutoController::class, 'buscar']);
Route::get('v2/busca/rastreabilidade_drafts', [CustomRastreabilidadesDraftController::class, 'index']);
Route::delete('v2/delete/rastreabilidade_drafts', [CustomRastreabilidadesDraftController::class, 'destroy']);

Route::get('v2/rastreabilidade_history/{id}', [CustomRastreabilidadeController::class, 'getHistory']);

Route::get('v2/files/rastreabilidade/{rastreabilidade_id}', [FileServerController::class, 'getFilesByRastreabilidade']);
Route::get('v2/files/rastreabilidades-with-files', [FileServerController::class, 'getRastreabilidadesWithFiles']);
Route::post('v2/files/upload', [FileServerController::class, 'upload'])->middleware('auth:api');
Route::get('v2/files/download/{rastreabilidade_id}/{type}/{filename}/{frendly_name}', [FileServerController::class, 'downloadFile']);


Route::get('v2/test', function () {
    return 'Middleware funcionando!';
})->middleware('validate.rastreabilidade');


Route::put('v2/users/{id}/password', [UserController::class, 'updatePassword'])->middleware('auth:api');
Route::get('v2/users/{id}/roles', [UserController::class, 'getRoles'])->middleware('auth:api');
Route::get('v2/users/all', [UserController::class, 'getAllUsers'])->middleware('auth:api');
