<?php

use App\Http\Controllers\AcademicCalendarEventController;
use App\Http\Controllers\AccreditationController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardActionController;
use App\Http\Controllers\AdminTestController;
use App\Http\Controllers\BasicEducationLevelController;
use App\Http\Controllers\BoardMemberController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\CourseGuideOptionController;
use App\Http\Controllers\EmergencyContactController;
use App\Http\Controllers\EmergencyProcedureController;
use App\Http\Controllers\EnrollmentFaqController;
use App\Http\Controllers\EnrollmentRequirementController;
use App\Http\Controllers\EnrollmentStepController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\HealthProtocolController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OfficeDirectoryController;
use App\Http\Controllers\OsasOrganizationController;
use App\Http\Controllers\OsasProfileController;
use App\Http\Controllers\OsasServiceCardController;
use App\Http\Controllers\ProgramDetailController;
use App\Http\Controllers\ScholarshipController;
use App\Http\Controllers\SeniorHighTrackController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/programs/{slug}', [ProgramDetailController::class, 'show'])->name('programs.show');
Route::post('/contact-messages', [ContactMessageController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact-messages.store');

Route::middleware('guest')->group(function (): void {
    Route::get('/admin/login', [AdminAuthController::class, 'create'])->name('admin.login');
    Route::post('/admin/login', [AdminAuthController::class, 'store'])->name('admin.login.store');
});

Route::middleware(['auth', 'admin', 'admin-dashboard-section'])->group(function (): void {
    Route::get('/admin', [AdminTestController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin-test', [AdminTestController::class, 'index'])->name('admin.test');
    Route::post('/admin/logout', [AdminAuthController::class, 'destroy'])->name('admin.logout');

    Route::get('/admin/contact-messages', [ContactMessageController::class, 'index'])->name('admin.contact-messages.index');
    Route::get('/admin/contact-messages/{contactMessage}', [ContactMessageController::class, 'show'])->name('admin.contact-messages.show');
    Route::patch('/admin/contact-messages/{contactMessage}/status', [ContactMessageController::class, 'update'])->name('admin.contact-messages.update');
    Route::delete('/admin/contact-messages/{contactMessage}', [ContactMessageController::class, 'destroy'])->name('admin.contact-messages.destroy');

    Route::post('/admin-test/programs', [AdminTestController::class, 'storeProgram'])->name('admin.programs.store');
    Route::put('/admin-test/programs/{program}', [AdminTestController::class, 'updateProgram'])->name('admin.programs.update');
    Route::delete('/admin-test/programs/{program}', [AdminTestController::class, 'destroyProgram'])->name('admin.programs.destroy');

    Route::post('/admin-test/basic-education-levels', [BasicEducationLevelController::class, 'store'])->name('admin.basic-education-levels.store');
    Route::put('/admin-test/basic-education-levels/{basicEducationLevel}', [BasicEducationLevelController::class, 'update'])->name('admin.basic-education-levels.update');
    Route::delete('/admin-test/basic-education-levels/{basicEducationLevel}', [BasicEducationLevelController::class, 'destroy'])->name('admin.basic-education-levels.destroy');

    Route::post('/admin-test/senior-high-tracks', [SeniorHighTrackController::class, 'store'])->name('admin.senior-high-tracks.store');
    Route::put('/admin-test/senior-high-tracks/{seniorHighTrack}', [SeniorHighTrackController::class, 'update'])->name('admin.senior-high-tracks.update');
    Route::delete('/admin-test/senior-high-tracks/{seniorHighTrack}', [SeniorHighTrackController::class, 'destroy'])->name('admin.senior-high-tracks.destroy');

    Route::post('/course-guide-options', [CourseGuideOptionController::class, 'store'])->name('course-guide-options.store');
    Route::put('/course-guide-options/{courseGuideOption}', [CourseGuideOptionController::class, 'update'])->name('course-guide-options.update');
    Route::delete('/course-guide-options/{courseGuideOption}', [CourseGuideOptionController::class, 'destroy'])->name('course-guide-options.destroy');

    Route::post('/admin-test/news', [AdminTestController::class, 'storeNews'])->name('admin.news.store');
    Route::put('/admin-test/news/{newsItem}', [AdminTestController::class, 'updateNews'])->name('admin.news.update');
    Route::delete('/admin-test/news/{newsItem}', [AdminTestController::class, 'destroyNews'])->name('admin.news.destroy');
    Route::patch('/admin/news/{newsItem}/featured', [AdminDashboardActionController::class, 'toggleFeaturedNews'])->name('admin.news.featured');

    Route::post('/board-members', [BoardMemberController::class, 'store'])->name('board-members.store');
    Route::put('/board-members/{boardMember}', [BoardMemberController::class, 'update'])->name('board-members.update');
    Route::delete('/board-members/{boardMember}', [BoardMemberController::class, 'destroy'])->name('board-members.destroy');

    Route::post('/accreditations', [AccreditationController::class, 'store'])->name('accreditations.store');
    Route::put('/accreditations/{accreditation}', [AccreditationController::class, 'update'])->name('accreditations.update');
    Route::delete('/accreditations/{accreditation}', [AccreditationController::class, 'destroy'])->name('accreditations.destroy');

    Route::post('/office-directories', [OfficeDirectoryController::class, 'store'])->name('office-directories.store');
    Route::put('/office-directories/{officeDirectory}', [OfficeDirectoryController::class, 'update'])->name('office-directories.update');
    Route::delete('/office-directories/{officeDirectory}', [OfficeDirectoryController::class, 'destroy'])->name('office-directories.destroy');

    Route::post('/facilities', [FacilityController::class, 'store'])->name('facilities.store');
    Route::put('/facilities/{facility}', [FacilityController::class, 'update'])->name('facilities.update');
    Route::delete('/facilities/{facility}', [FacilityController::class, 'destroy'])->name('facilities.destroy');

    Route::post('/academic-calendar', [AcademicCalendarEventController::class, 'store'])->name('academic-calendar.store');
    Route::put('/academic-calendar/{academicCalendarEvent}', [AcademicCalendarEventController::class, 'update'])->name('academic-calendar.update');
    Route::delete('/academic-calendar/{academicCalendarEvent}', [AcademicCalendarEventController::class, 'destroy'])->name('academic-calendar.destroy');

    Route::post('/scholarships', [ScholarshipController::class, 'store'])->name('scholarships.store');
    Route::put('/scholarships/{scholarship}', [ScholarshipController::class, 'update'])->name('scholarships.update');
    Route::delete('/scholarships/{scholarship}', [ScholarshipController::class, 'destroy'])->name('scholarships.destroy');

    Route::post('/emergency-contacts', [EmergencyContactController::class, 'store'])->name('emergency-contacts.store');
    Route::put('/emergency-contacts/{emergencyContact}', [EmergencyContactController::class, 'update'])->name('emergency-contacts.update');
    Route::delete('/emergency-contacts/{emergencyContact}', [EmergencyContactController::class, 'destroy'])->name('emergency-contacts.destroy');

    Route::post('/emergency-procedures', [EmergencyProcedureController::class, 'store'])->name('emergency-procedures.store');
    Route::put('/emergency-procedures/{emergencyProcedure}', [EmergencyProcedureController::class, 'update'])->name('emergency-procedures.update');
    Route::delete('/emergency-procedures/{emergencyProcedure}', [EmergencyProcedureController::class, 'destroy'])->name('emergency-procedures.destroy');

    Route::post('/osas-profile', [OsasProfileController::class, 'save'])->name('osas-profile.save');
    Route::post('/health-protocols', [HealthProtocolController::class, 'save'])->name('health-protocols.save');

    Route::post('/osas-organizations', [OsasOrganizationController::class, 'store'])->name('osas-organizations.store');
    Route::put('/osas-organizations/{osasOrganization}', [OsasOrganizationController::class, 'update'])->name('osas-organizations.update');
    Route::delete('/osas-organizations/{osasOrganization}', [OsasOrganizationController::class, 'destroy'])->name('osas-organizations.destroy');

    Route::post('/osas-service-cards', [OsasServiceCardController::class, 'store'])->name('osas-service-cards.store');
    Route::put('/osas-service-cards/{osasServiceCard}', [OsasServiceCardController::class, 'update'])->name('osas-service-cards.update');
    Route::delete('/osas-service-cards/{osasServiceCard}', [OsasServiceCardController::class, 'destroy'])->name('osas-service-cards.destroy');

    Route::post('/program-details', [ProgramDetailController::class, 'save'])->name('program-details.save');
    Route::delete('/program-details/{programDetail}', [ProgramDetailController::class, 'destroy'])->name('program-details.destroy');

    Route::post('/enrollment-steps', [EnrollmentStepController::class, 'store'])->name('enrollment-steps.store');
    Route::put('/enrollment-steps/{enrollmentStep}', [EnrollmentStepController::class, 'update'])->name('enrollment-steps.update');
    Route::delete('/enrollment-steps/{enrollmentStep}', [EnrollmentStepController::class, 'destroy'])->name('enrollment-steps.destroy');

    Route::post('/enrollment-requirements', [EnrollmentRequirementController::class, 'store'])->name('enrollment-requirements.store');
    Route::put('/enrollment-requirements/{enrollmentRequirement}', [EnrollmentRequirementController::class, 'update'])->name('enrollment-requirements.update');
    Route::delete('/enrollment-requirements/{enrollmentRequirement}', [EnrollmentRequirementController::class, 'destroy'])->name('enrollment-requirements.destroy');

    Route::post('/enrollment-faqs', [EnrollmentFaqController::class, 'store'])->name('enrollment-faqs.store');
    Route::put('/enrollment-faqs/{enrollmentFaq}', [EnrollmentFaqController::class, 'update'])->name('enrollment-faqs.update');
    Route::delete('/enrollment-faqs/{enrollmentFaq}', [EnrollmentFaqController::class, 'destroy'])->name('enrollment-faqs.destroy');
});
