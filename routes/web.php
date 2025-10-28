<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/',[\App\Http\Controllers\Frontend\HomeController::class,'index'])->name('frontend.home');

Route::get('/about', [\App\Http\Controllers\Frontend\AboutController::class,'index'])->name('frontend.about');

Route::get('/service/{id}', [\App\Http\Controllers\Frontend\ServiceController::class,'index'])->name('frontend.service');

Route::get('/careers',[\App\Http\Controllers\Frontend\CareerController::class,'index'])->name('frontend.career');

Route::get('/contact',[\App\Http\Controllers\Frontend\ContactController::class,'index'])->name('frontend.contact');

Route::post('/contact', [\App\Http\Controllers\Frontend\ContactController::class, 'store'])->name('frontend.contact.store');


Route::get('/download-brochure', function () {
    $filePath = public_path('brochures/Teamwork Profile 2020.pdf');

    if (file_exists($filePath)) {
        return response()->download($filePath, 'Teamwork_Profile_2020.pdf');
    }

    abort(404);
})->name('download.brochure');




require __DIR__.'/auth.php';
require __DIR__.'/admin.php';


