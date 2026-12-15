<?php

use App\Http\Controllers\CodigoQrController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/codigos');

Route::post('codigos/vista-previa', [CodigoQrController::class, 'vistaPrevia'])->name('codigos.vista-previa');
Route::post('codigos/pdf-multiple', [CodigoQrController::class, 'pdfMultiple'])->name('codigos.pdf-multiple');

Route::controller(CodigoQrController::class)->prefix('codigos/{codigo}')->name('codigos.')->group(function () {
    Route::get('imagen', 'imagen')->name('imagen');
    Route::get('png', 'png')->name('png');
    Route::get('svg', 'svg')->name('svg');
    Route::get('pdf', 'pdf')->name('pdf');
});

Route::resource('codigos', CodigoQrController::class)->parameters(['codigos' => 'codigo']);
