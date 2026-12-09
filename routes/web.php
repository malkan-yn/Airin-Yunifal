<?php

use App\Http\Controllers\StoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StoryController::class, 'index'])->name('story.home');
Route::get('/api/story', [StoryController::class, 'chaptersJson'])->name('story.json');
