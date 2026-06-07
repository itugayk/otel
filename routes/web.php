<?php

use App\Http\Controllers\AmenityController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\RoomController;
use App\Livewire\ReservationWizard;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/odalar', [RoomController::class, 'index'])->name('rooms.index');
Route::get('/odalar/{room}', [RoomController::class, 'show'])->name('rooms.show');

Route::get('/olanaklar', [AmenityController::class, 'index'])->name('amenities');

Route::get('/galeri', [GalleryController::class, 'index'])->name('gallery');

Route::get('/konum', [LocationController::class, 'index'])->name('location');

Route::get('/rezervasyon', ReservationWizard::class)->name('reservation');

Route::get('/iletisim', [ContactController::class, 'index'])->name('contact');
Route::post('/iletisim', [ContactController::class, 'submit'])->name('contact.submit');

// Coolify sağlık kontrolü (nginx de /up döndürür; bu yedek)
Route::get('/health', fn () => response()->json(['status' => 'ok', 'time' => now()->toIso8601String()]));
