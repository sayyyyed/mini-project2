<?php

use App\Http\Controllers\AnnouncementController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('announcements.index');
});

Route::resource('announcements', AnnouncementController::class);

// Fitur Tambahan
Route::post('announcements/{announcement}/like', [AnnouncementController::class, 'like'])->name('announcements.like');
Route::post('announcements/{announcement}/comment', [AnnouncementController::class, 'addComment'])->name('announcements.comment');
Route::get('announcements/export/pdf', [AnnouncementController::class, 'exportPdf'])->name('announcements.export.pdf');