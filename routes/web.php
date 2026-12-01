<?php

use App\Http\Controllers\AcademicCalendarEventController;
use App\Http\Controllers\AccreditationController;
use App\Http\Controllers\AdminTestController;
use App\Http\Controllers\BoardMemberController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OfficeDirectoryController;
use App\Http\Controllers\ScholarshipController;
use App\Models\BoardMember;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);

// Admin Test Dashboard Routes
Route::get('/admin-test', [AdminTestController::class, 'index'])->name('admin.test');

Route::post('/admin-test/programs', [AdminTestController::class, 'storeProgram'])->name('admin.programs.store');
Route::put('/admin-test/programs/{program}', [AdminTestController::class, 'updateProgram'])->name('admin.programs.update');
Route::delete('/admin-test/programs/{program}', [AdminTestController::class, 'destroyProgram'])->name('admin.programs.destroy');

Route::post('/admin-test/news', [AdminTestController::class, 'storeNews'])->name('admin.news.store');
Route::put('/admin-test/news/{newsItem}', [AdminTestController::class, 'updateNews'])->name('admin.news.update');
Route::delete('/admin-test/news/{newsItem}', [AdminTestController::class, 'destroyNews'])->name('admin.news.destroy');

if (Schema::hasTable('board_members') && Schema::hasColumn('board_members', 'parent_id')) {
    $boardRoots = BoardMember::whereNull('parent_id')
        ->orderBy('sort_order')
        ->orderBy('id')
        ->with('children')
        ->get();
} else {
    $boardRoots = collect();
}

// CRUD routes for the org chart:
Route::post('/board-members', [BoardMemberController::class, 'store'])->name('board-members.store');
Route::put('/board-members/{boardMember}', [BoardMemberController::class, 'update'])->name('board-members.update');
Route::delete('/board-members/{boardMember}', [BoardMemberController::class, 'destroy'])->name('board-members.destroy');

// CRUD routes for the accreditation:
Route::post('/accreditations', [AccreditationController::class, 'store'])->name('accreditations.store');
Route::put('/accreditations/{accreditation}', [AccreditationController::class, 'update'])->name('accreditations.update');
Route::delete('/accreditations/{accreditation}', [AccreditationController::class, 'destroy'])->name('accreditations.destroy');

// CRUD routes for the office directory:
Route::post('/office-directories', [OfficeDirectoryController::class, 'store'])->name('office-directories.store');
Route::put('/office-directories/{officeDirectory}', [OfficeDirectoryController::class, 'update'])->name('office-directories.update');
Route::delete('/office-directories/{officeDirectory}', [OfficeDirectoryController::class, 'destroy'])->name('office-directories.destroy');

// CRUD routes for campus facilities:
Route::post('/facilities', [FacilityController::class, 'store'])->name('facilities.store');
Route::put('/facilities/{facility}', [FacilityController::class, 'update'])->name('facilities.update');
Route::delete('/facilities/{facility}', [FacilityController::class, 'destroy'])->name('facilities.destroy');

// CRUD routes for academic calendar events:
Route::post('/academic-calendar', [AcademicCalendarEventController::class, 'store'])->name('academic-calendar.store');
Route::put('/academic-calendar/{academicCalendarEvent}', [AcademicCalendarEventController::class, 'update'])->name('academic-calendar.update');
Route::delete('/academic-calendar/{academicCalendarEvent}', [AcademicCalendarEventController::class, 'destroy'])->name('academic-calendar.destroy');

// CRUD routes for scholarships:
Route::post('/scholarships', [ScholarshipController::class, 'store'])->name('scholarships.store');
Route::put('/scholarships/{scholarship}', [ScholarshipController::class, 'update'])->name('scholarships.update');
Route::delete('/scholarships/{scholarship}', [ScholarshipController::class, 'destroy'])->name('scholarships.destroy');
