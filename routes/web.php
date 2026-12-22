<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\ExplorePage;
use App\Livewire\DestinationsPage;
use App\Livewire\DestinationDetailPage;
use App\Livewire\StoriesPage;
use App\Livewire\MapPage;
use App\Livewire\AboutPage;

Route::get('/', ExplorePage::class)->name('home');
Route::get('/destinasi', DestinationsPage::class)->name('destinations');
Route::get('/wisata/{slug}', DestinationDetailPage::class)->name('destination.detail');
Route::get('/cerita', StoriesPage::class)->name('stories');
Route::get('/peta', MapPage::class)->name('map');
Route::get('/tentang', AboutPage::class)->name('about');
