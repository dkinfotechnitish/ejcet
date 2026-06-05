<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\aiController;
use App\Http\Controllers\authController;
use App\Http\Controllers\BulkCollegeController;
use App\Http\Controllers\CandidateProfileController;
use App\Http\Controllers\CollegeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DocAnnouncementController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\HeaderController;
use App\Http\Controllers\InfoBulletinController;
use App\Http\Controllers\instituteController;
use App\Http\Controllers\PolicyController;
use App\Http\Controllers\SyllabusAdminController;
use App\Http\Controllers\SyllabusController;
use App\Http\Controllers\ModalController;
use Illuminate\Support\Facades\Route;


Route::view('test', 'test');

Route::get('/', [FrontendController::class, 'ViewMaster']);
Route::get('course', [FrontendController::class, 'ViewCourse']);
Route::get('scholrship', [FrontendController::class, 'ViewScholrship']);
Route::get('info-bulletin', [FrontendController::class, 'ViewInfoBulletin']);
Route::get('about-us', [FrontendController::class, 'ViewInfoAboutUs']);
Route::get('syllabus-pattern', [FrontendController::class, 'ViewSyllabus']);



Route::get('copyright-policy', [PolicyController::class, 'CopyrightPrivacy']);
Route::get('disclaimer', [PolicyController::class, 'ViewDisclaimer']);
Route::get('privacy-policy', [PolicyController::class, 'PrivacyPolicy']);
Route::get('term-condition', [PolicyController::class, 'TermCondition']);
Route::get('refund', [PolicyController::class, 'ViewRefund']);
Route::get('faq', [FaqController::class, 'ViewFaq']);

Route::view('askai', 'ask-ai');

Route::get('contact-us', [FrontendController::class, 'ViewContact']);

Route::view('registration', 'apply');
Route::view('enquiry', 'enquiry');

Route::post('ask-ai', [aiController::class, 'aiResponse'])->name('ask.ai');
Route::get('participating-institute', [instituteController::class, 'participatingInstitute']);

Route::view('login', 'auth.sign_in')->name('login');

// Route::view('signup', 'auth.sign_up');
// Route::post('/register', [authController::class, 'register'])->name('register');

Route::post('/login', [authController::class, 'login']);

Route::post('/logout', [authController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {

    Route::prefix('admin')->name('admin.')->group(function () {

        Route::get('/', [AdminController::class, 'viewMaster'])->name('index');

        Route::prefix('home')->name('home.')->group(function () {

            Route::view('/notice', 'admin.home.notice')->name('notice');

            Route::view('/navbar', 'admin.home.navbar')->name('navbar');

            Route::post('/submit-header', [HeaderController::class, 'HomesubmitHeader'])
                ->name('submitHeader');
            // Route::get('head/edit/{id}', [HeaderController::class, 'editHead'])
            //     ->name('head.edit');
            Route::put('head/update/{id}', [HeaderController::class, 'updateHead'])
                ->name('update.Head');
            Route::get('/header-list', [HeaderController::class, 'headerList'])
                ->name('header.list');
            Route::delete('header/delete/{id}', [HeaderController::class, 'deleteHead'])->name('header.delete');

            Route::post('/submit-menu', [HeaderController::class, 'HomesubmitMenu'])
                ->name('submitMenu');
            Route::get('menu/edit/{id}', [HeaderController::class, 'editMenu'])
                ->name('menu.edit');
            Route::put('menu/update/{id}', [HeaderController::class, 'updateMenu'])
                ->name('menu.update');

            Route::delete('menu/delete/{id}', [HeaderController::class, 'deleteMenu'])->name('menu.delete');

            // Hero section

            Route::post('/submit-hero', [HeaderController::class, 'submitHero'])
                ->name('submitHero');
            Route::get('hero/edit/{id}', [HeaderController::class, 'editHero'])
                ->name('hero.edit');
            Route::put('hero/update/{id}', [HeaderController::class, 'updateHero'])
                ->name('hero.update');

            Route::delete('hero/delete/{id}', [HeaderController::class, 'deleteHero'])->name('hero.delete');

            // current event

            Route::post('/submit-notice', [AdminController::class, 'HomeSubmitNotice'])
                ->name('submitNotice');

            Route::get('/notice-list', [AdminController::class, 'noticeList'])
                ->name('notice.list');

            Route::get('notice/edit/{id}', [AdminController::class, 'editNotice'])
                ->name('notice.edit');

            Route::put('notice/update/{id}', [AdminController::class, 'updateNotice'])
                ->name('notice.update');

            Route::delete('notice/delete/{id}', [AdminController::class, 'deleteNotice'])
                ->name('notice.delete');

            // current event

            Route::view('/link', 'admin.home.current-event')->name('currentEvent');

            Route::post('/submit-event', [AdminController::class, 'HomeSubmitEvent'])
                ->name('submitEvent');

            Route::get('/event-list', [AdminController::class, 'eventList'])
                ->name('event.list');

            Route::get('event/edit/{id}', [AdminController::class, 'EditEvent'])
                ->name('event.edit');

            Route::put('event/update/{id}', [AdminController::class, 'UpdateEvent'])
                ->name('event.update');

            Route::delete('event/delete/{id}', [AdminController::class, 'DeleteEvent'])
                ->name('event.delete');
        });

        Route::prefix('college')->name('college.')->group(function () {

            Route::view('/', 'admin.colleges.index')->name('index');
            Route::view('bulk', 'admin.colleges.bulk')->name('bulk');


            Route::get('list', [CollegeController::class, 'CollegeList'])
                ->name('list');
            Route::get('second-list', [CollegeController::class, 'CollegelistSecond'])
                ->name('second.list');

            Route::get('list-filter', [CollegeController::class, 'CollegeList'])
                ->name('list.filter');

            Route::post('store', [CollegeController::class, 'CollegeStore'])
                ->name('store');

            Route::get('edit/{id}', [CollegeController::class, 'editCollege'])
                ->name('edit');

            Route::put('update/{id}', [CollegeController::class, 'updateCollege'])
                ->name('update');

            Route::delete('delete/{id}', [CollegeController::class, 'deleteCollege'])
                ->name('delete');

            // head section

            Route::view('top', 'admin.colleges.head')->name('head');

            Route::get('top/list', [CollegeController::class, 'CollegeHeadList'])
                ->name('top.list');

            Route::post('top/store', [CollegeController::class, 'CollegeHeadStore'])
                ->name('head.store');

            Route::get('top/edit/{id}', [CollegeController::class, 'editHeadCollege'])
                ->name('head.edit');

            Route::put('top/update/{id}', [CollegeController::class, 'updateHeadCollege'])
                ->name('head.update');

            Route::delete('top/delete/{id}', [CollegeController::class, 'deleteHeadCollege'])
                ->name('head.delete');

            Route::post('/upload-csv', [BulkCollegeController::class, 'uploadCSV'])->name('upload-csv');
            Route::post('/import-csv', [BulkCollegeController::class, 'importCSV'])->name('import-csv');
            Route::delete('bulk/delete', [BulkCollegeController::class, 'DeleteCSV'])->name('bulk.delete');
        });

        Route::prefix('about')->name('about.')->group(function () {

            Route::view('/', 'admin.about.index')->name('index');

            Route::get('list', [AboutController::class, 'AboutSectionList'])
                ->name('list');

            Route::post('store', [AboutController::class, 'store'])
                ->name('store');

            Route::get('edit/{id}', [AboutController::class, 'edit'])
                ->name('edit');

            Route::put('update/{id}', [AboutController::class, 'update'])
                ->name('update');

            Route::delete('delete/{id}', [AboutController::class, 'destroy'])
                ->name('delete');
        });

        Route::prefix('course')->name('course.')->group(function () {

            Route::get('/', [CourseController::class, 'index'])
                ->name('index');

            Route::get('category', [CourseController::class, 'indexCategory'])
                ->name('category.index');

            Route::get('list', [CourseController::class, 'list'])
                ->name('list');

            Route::get('category/list', [CourseController::class, 'listCategory'])
                ->name('category.list');

            Route::post('/category/store', [CourseController::class, 'CourseCategory'])
                ->name('category.store');

            Route::post('/course/store', [CourseController::class, 'storeCourse'])
                ->name('store');

            Route::get('edit/{id}', [CourseController::class, 'edit'])
                ->name('edit');

            Route::get('category/edit/{id}', [CourseController::class, 'editCategory'])
                ->name('category.edit');

            // Update
            Route::put('update/{id}', [CourseController::class, 'update'])
                ->name('update');

            // Update Category
            Route::put('category/update/{id}', [CourseController::class, 'updateCategory'])
                ->name('category.update');

            // Delete
            Route::delete('delete/{id}', [CourseController::class, 'destroy'])
                ->name('delete');

            Route::delete(
                'category/delete/{id}',
                [CourseController::class, 'destroyCategory']
            )->name('category.delete');
        });

        Route::prefix('info-bulletin')->name('info.bulletin.')->group(function () {
            Route::view('/', 'admin.infoBuletin.index')->name('index');

            Route::post('store', [InfoBulletinController::class, 'InfoBulletinStore'])
                ->name('store');

            Route::get('list', [InfoBulletinController::class, 'InfoBulletinList'])
                ->name('list');

            Route::get('edit/{id}', [InfoBulletinController::class, 'infoBulletinEdit'])
                ->name('edit');

            Route::put('update/{id}', [InfoBulletinController::class, 'infoBulletinUpdate'])
                ->name('update');

            Route::delete('delete/{id}', [InfoBulletinController::class, 'infoBulletinDelete'])
                ->name('delete');
        });

        Route::prefix('scholarship')->name('scholarship.')->group(function () {
            Route::view('/', 'admin.scholarship.index')->name('index');

            Route::post('store', [SyllabusController::class, 'InfoScholarshipStore'])
                ->name('store');

            Route::get('list', [SyllabusController::class, 'InfoScholarshipList'])
                ->name('list');

            Route::get('edit/{id}', [SyllabusController::class, 'infoScholarshipEdit'])
                ->name('edit');

            Route::put('update/{id}', [SyllabusController::class, 'infoScholarshipUpdate'])
                ->name('update');

            Route::delete('delete/{id}', [SyllabusController::class, 'infoScholarshipDelete'])
                ->name('delete');
        });

        Route::prefix('docs')->name('announcement.docs.')->group(function () {
            Route::view('/', 'admin.document.index')->name('index');

            Route::post('store', [DocAnnouncementController::class, 'InfoDocAnnouncementStore'])
                ->name('store');

            Route::get('list', [DocAnnouncementController::class, 'InfoDocAnnouncementList'])
                ->name('list');

            Route::get('edit/{id}', [DocAnnouncementController::class, 'infoDocAnnouncementEdit'])
                ->name('edit');

            Route::put('update/{id}', [DocAnnouncementController::class, 'infoDocAnnouncementUpdate'])
                ->name('update');

            Route::delete('delete/{id}', [DocAnnouncementController::class, 'infoDocAnnouncementDelete'])
                ->name('delete');
        });

        Route::prefix('profile')->name('candidate.profile.')->group(function () {

            Route::view('/', 'admin.document.candidate-profile')->name('index');

            Route::post('store', [CandidateProfileController::class, 'CandidateProfileStore'])
                ->name('store');

            Route::get('list', [CandidateProfileController::class, 'CandidateProfileList'])
                ->name('list');

            Route::get('edit/{id}', [CandidateProfileController::class, 'CandidateProfileEdit'])
                ->name('edit');

            Route::put('update/{id}', [CandidateProfileController::class, 'CandidateProfileUpdate'])
                ->name('update');

            Route::delete('delete/{id}', [CandidateProfileController::class, 'CandidateProfileDelete'])
                ->name('delete');
        });


        Route::prefix('contact')->name('contact.')->group(function () {

            Route::view('/', 'admin.contact.index')->name('index');

            Route::post('store', [ContactController::class, 'store'])
                ->name('store');

            Route::get('list', [ContactController::class, 'List'])
                ->name('list');

            Route::get('edit/{id}', [ContactController::class, 'edit'])
                ->name('edit');

            Route::put('update/{id}', [ContactController::class, 'update'])
                ->name('update');

            Route::delete('delete/{id}', [ContactController::class, 'delete'])
                ->name('delete');
        });

        Route::prefix('syllabus')->name('syllabus.')->group(function () {

            Route::view('/', 'admin.syllabus.index')->name('index');

            Route::post('store', [SyllabusAdminController::class, 'store'])
                ->name('store');

            Route::get('list', [SyllabusAdminController::class, 'List'])
                ->name('list');

            Route::get('edit/{id}', [SyllabusAdminController::class, 'edit'])
                ->name('edit');

            Route::put('update/{id}', [SyllabusAdminController::class, 'update'])
                ->name('update');

            Route::delete('delete/{id}', [SyllabusAdminController::class, 'delete'])
                ->name('delete');
        });

        Route::prefix('policy')->name('policy.')->group(function () {

            Route::view('/', 'admin.policy.index')->name('index');

            Route::post('store', [PolicyController::class, 'store'])
                ->name('store');

            Route::get('list', [PolicyController::class, 'List'])
                ->name('list');

            Route::get('edit/{id}', [PolicyController::class, 'edit'])
                ->name('edit');

            Route::put('update/{id}', [PolicyController::class, 'update'])
                ->name('update');

            Route::delete('delete/{id}', [PolicyController::class, 'delete'])
                ->name('delete');
        });

        Route::prefix('faq')->name('faq.')->group(function () {
            Route::view('/', 'admin.faq.index')->name('index');

            Route::post('store', [FaqController::class, 'Store'])
                ->name('store');

            Route::get('list', [FaqController::class, 'List'])
                ->name('list');

            Route::get('edit/{id}', [FaqController::class, 'Edit'])
                ->name('edit');

            Route::put('update/{id}', [FaqController::class, 'Update'])
                ->name('update');

            Route::delete('delete/{id}', [FaqController::class, 'Delete'])
                ->name('delete');
        });

        Route::get('enquiry', [EnquiryController::class, 'EnquiryList'])->name('enquiry.list');
        Route::put('enquiry/update/{id}', [EnquiryController::class, 'EnquiryUpdate'])->name('enquiry.update');
        Route::get('enquiry/edit/{id}', [EnquiryController::class, 'editEnquiry'])->name('enquiry.edit');
        Route::delete('enquiry/delete/{id}', [EnquiryController::class, 'deleteEnquiry'])->name('enquiry.delete');

    });
});

Route::post('enquiry/submit', [EnquiryController::class, 'EnquirySubmit'])->name('enquiry.submit');
