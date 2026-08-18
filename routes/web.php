<?php

use App\Http\Controllers\Admin\AdminCotroller;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\ReservationController;
use App\Http\Controllers\Admin\TableController;
use App\Http\Controllers\Frontend\CategoryController as FrontendCategoryController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\MenuController as FrontendMenuController;
use App\Http\Controllers\Frontend\ReservationController as FrontendReservationController;
use App\Http\Controllers\Frontend\WelcomeController;
use App\Http\Controllers\Frontend\AboutUsController;
use App\Http\Controllers\Frontend\GalleryController;
use App\Http\Controllers\Admin\PopupController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [WelcomeController::class, 'index']);

Route::get('/categories', [FrontendCategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/{category}', [FrontendCategoryController::class, 'show'])->name('categories.show');
Route::get('/menus', [FrontendMenuController::class, 'index'])->name('menus.index');
Route::get('/reservations/step-one', [FrontendReservationController::class, 'stepOne'])->name('reservations.step.one');
Route::post('/reservations/step-one', [FrontendReservationController::class, 'storeStepOne'])->name('reservations.store.step.one');
// Route::get('/reservations/step-two', [FrontendReservationController::class, 'stepTwo'])->name('reservations.step.two');
Route::post('/reservations/step-two', [FrontendReservationController::class, 'storeStepTwo'])->name('reservations.store.step.two');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'contact'])->name('save.contact');
Route::get('/thank-you', [WelcomeController::class, 'thankyou'])->name('thankyou');
Route::get('/about', [AboutUsController::class, 'index'])->name('aboutus.index');

Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware(['auth', 'admin_auth'])->name('admin.')->prefix('admin')->group(function () {
    Route::get('/', [AdminCotroller::class, 'index'])->name('index');
    Route::resource('/categories', CategoryController::class);
    Route::resource('/menus', MenuController::class);
    Route::resource('/tables', TableController::class);
    Route::resource('/reservations', ReservationController::class);
     /* Popup CRUD */
    Route::get   ('popups',          [PopupController::class, 'index'])->name('popups.index');
    Route::get   ('popups/create',   [PopupController::class, 'create'])->name('popups.create');
    Route::post  ('popups',          [PopupController::class, 'store'])->name('popups.store');
    Route::get   ('popups/{popup}/edit', [PopupController::class, 'edit'])->name('popups.edit');
    Route::put   ('popups/{popup}',  [PopupController::class, 'update']) ->name('popups.update');
    Route::patch ('popups/{popup}/toggle', [PopupController::class, 'toggle'])->name('popups.toggle');
    Route::delete('popups/{popup}',  [PopupController::class, 'destroy']) ->name('popups.destroy');
});

require __DIR__ . '/auth.php';
