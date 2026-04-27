<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ContactController;
use App\Models\Car;
use App\Models\Event;
Route::get('/', function () {
    return view('welcome');
});

Route::get('posts/create', [PostController::class, 'create'])->name('create');
Route::post('posts', [PostController::class, 'store'])->name('store');
Route::get('posts', [PostController::class, 'index'])->name('index');
Route::get('posts/{post}', [PostController::class, 'show'])->name('show');
Route::get('posts/{post}/edit', [PostController::class, 'edit'])->name('edit');
Route::put('posts/{post}/update', [PostController::class, 'update'])->name('update');
Route::delete('posts/{post}/destroy', [PostController::class, 'destroy'])->name('destroy');
Route::get('/contact/create', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('contacts', [ContactController::class, 'index'])->name('contact.index');
Route::get('/about', function(){
     return view('about');
})->name('about');
Route::get('/colors', function(){
     $colors = ['red', 'blue', 'green', 'yellow'];
    return view('colors', ['colors' => $colors]);
})->name('colors');
Route::patch('posts/{post}', [PostController::class, 'updateStatus'])->name('posts.updateStatus');
Route::get('/display-cars', function () 
{

    $cars = [
        Car::create([
            'name' => 'BMW',
            'year' => 2022,
            'totalDistance' => 15000
        ]),
        Car::create([
            'name' => 'Audi',
            'year' => 2020,
            'totalDistance' => 30000
        ]),
        Car::create([
            'name' => 'Tesla',
            'year' => 2023,
            'totalDistance' => 5000
        ]),
    ];

    return view('cars.index', [
        'cars' => $cars
    ]);
});

Route::post('posts/{post}/duplicate', [PostController::class, 'duplicate'])->name('duplicate');
Route::get('/display-event', function () 
{
    $events = [
            Event::create([
                'title' => 'Vasaras koncerts',
                'date' => "2024‑08‑15",
                'attendeeCount' => 0
            ]),
            Event::create([
                'title' => "Rīgas maratons",
                'date' => "2025‑04‑20",
                'attendeeCount' => 5000
            ])
        ];
return $events;
});