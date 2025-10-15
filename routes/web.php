<?php

use App\Http\Controllers\MainController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//ASSINATURA BASE DE UMA ROTA
// Route::verb("uri", callback); - O callback é a ação que vai ser executada quando a rota for acionada

//EXEMPLO: rota com função anônima
Route::get('/rota', function() {
    return '<h1>Olá Laravel</h1>';
});

Route::get('/user', function() {
    return '<h1>Aqui está o usuário: </h1>';
});

Route::get('/injection', function(Request $request){
    var_dump($request);
});

Route::match(['get,', 'post'], '/match', function(Request $request){
    return '<h1> Aceita GET e POST </h1>';
});

Route::any('/any', function(Request $request){
    return '<h1> Aceita qualquer http verb </h1>';
});

Route::get('/index', [MainController::class, 'index']);
Route::get('/about', [MainController::class, 'about']);

Route::redirect('/saltar' , '/index');
Route::permanentRedirect('/saltar2', 'index');

Route::view('/view', 'home');
Route::view('/view2', 'home', ['myName' => "Maria Luiza B"]);

//----------------------------------------------
// ROUTE PARAMETERS
//----------------------------------------------
Route::get('/valor/{value}', [MainController::class, 'mostrarValor']);
Route::get('/valores/{value1}/{value2}', [MainController::class, 'mostrarValores']);
Route::get('/valores2/{value1}/{value2}', [MainController::class, 'mostrarValores2']);

Route::get('/opcional/{value?}', [MainController::class, 'mostrarValorOpcional']); //para valores opcionais adiciona o ? no final da assinatura do onde ficara o valor, ex: {value?}
Route::get('/opcional2/{value1}/{value2?}', [MainController::class, 'mostrarValorOpcional2']);

Route::get('/user/{user_id}/post/{post_id}', [MainController::class, 'mostrarPosts']);

//----------------------------------------------
// ROUTE PARAMETERS WITH CONSTRAINTS
//----------------------------------------------
Route::get('/exp1/{value}', function($value) {
    echo $value;
})->where('value', '[0-9]+');

Route::get('/exp2/{value}', function($value) {
    echo $value;
})->where('value', '[A-Za-z0-9]+');

Route::get('/exp3/{value1}/{value2}', function($value1, $value2) {
    echo "$value1<br>";
    echo $value2;
})->where([
    'value1'=> '[0-9]+',
    'value2' => '[A-Za-z]+'
]);