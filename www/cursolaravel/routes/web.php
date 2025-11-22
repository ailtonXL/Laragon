<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdutoController;


Route::resource('produto', ProdutoController::class);

//Route::any('/',function(){
//return
//});
//Route:: match (['post', 'get'],"/",function(){
//return
//});
//Route::get, post,any, match,resource
//Controllers criados a partir do comando php artisan make:controller --resource, já vem pré-pronto
//Controllers criados a partir do comando php artisan make:controller , Necessário colocar as functions
//php artisan route::list = mostra todas as rotas que estão disponíveis a partir do web.php
//schema= utilizado para comandos em banco de dados
