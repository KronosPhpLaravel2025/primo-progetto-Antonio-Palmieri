<?php

use App\Http\Controllers\Pagecontroller;
use Illuminate\Support\Facades\Route;
Route::get('/', function () {
    return view('welcome');
});
Route::get("chi-sono-io", function() {
   return view('about');
});
Route::get("contatti", function(){
    return view ('contact');
});
Route::get("data", function(){
    return "mandami la tua data di nascita";
});

// Rotta parametrica
Route::get('/servizi', function(){
    $array= ['marketing', 'web sites', 'resource'];
    return view ('service', ['services' => $array]);
});

Route::get('detail/{services}', function ($services){
      //leggere il parametro $service
    //dichiarare array $array
    //ciclo tutti gli elementi array
    //verifico se parametro esiste dentro array


});
Route::get('/', [Pagecontroller::class, 'homepage']);
Route::get('/chi-sono', [PageController::class, 'about']);
Route::get('/contatti', [PageController::class, 'contact']);
Route::get('/servizi', [PageController::class, 'services']);
Route::get('/dettaglio-servizio/{service}', [PageController::class, 'service']);
//63 Righe di codice


       
        
