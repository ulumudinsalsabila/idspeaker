<?php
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
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Speakers;
use App\Http\Controllers\PackageProgram;
use App\Http\Controllers\ImageUploadController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\PaymentPaypal;
/*
|--------------------------------------------------------------------------
| Laravel Dashboard
|--------------------------------------------------------------------------
|
*/
use App\Http\Controllers\Dashboard\AdSenses;
use App\Http\Controllers\Dashboard\Books;
use App\Http\Controllers\Dashboard\Categories;
use App\Http\Controllers\Dashboard\Clients;
use App\Http\Controllers\Dashboard\Dashboard;
use App\Http\Controllers\Dashboard\AboutController;
use App\Http\Controllers\Dashboard\Galleries;
use App\Http\Controllers\Dashboard\Instagrams;
use App\Http\Controllers\Dashboard\Links;
use App\Http\Controllers\Dashboard\Media;
use App\Http\Controllers\Dashboard\Menus;
use App\Http\Controllers\Dashboard\Messages;
use App\Http\Controllers\Dashboard\Posts;
use App\Http\Controllers\Dashboard\Roles;
use App\Http\Controllers\Dashboard\Seo;
use App\Http\Controllers\Dashboard\Settings;
use App\Http\Controllers\EventPlanner;
use App\Http\Controllers\Dashboard\Topics;
use App\Http\Controllers\Dashboard\Reservations;
use App\Http\Controllers\Payment;
use App\Http\Controllers\UserProfile;
use App\Http\Controllers\Dashboard\SpeakerControllers;
use App\Http\Controllers\Dashboard\EventControllers;
use App\Http\Controllers\Dashboard\CategoryControllers;
use App\Http\Controllers\Dashboard\TopicControllers;
use App\Http\Controllers\Dashboard\HistoryControllers;
use Illuminate\Support\Facades\Auth;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

/*
|--------------------------------------------------------------------------
| ImageUploadController
|--------------------------------------------------------------------------
|
*/
// Route::group(['middleware' => ['auth','role:Super-Admin']], function () {
Route::get('Dashboard/image/upload', [ImageUploadController::class, 'fileCreate']);
Route::post('Dashboard/image/upload/store', [ImageUploadController::class, 'fileStore']);
Route::post('Dashboard/Audio/upload/store', [ImageUploadController::class, 'AudioStore']);
Route::post('Dashboard/image/delete', [ImageUploadController::class, 'fileDestroy']);
// });
/*
|--------------------------------------------------------------------------
| Payment Routes
|--------------------------------------------------------------------------
|
*/
// route for processing payment
Route::get('/paypal', [PaymentPaypal::class, 'payWithpaypal']);
// route for check status of the payment
Route::get('/status', [PaymentPaypal::class, 'getPaymentStatus']);

/*
|--------------------------------------------------------------------------
| Public payment confirmation (from approval email)
|--------------------------------------------------------------------------
| Accessible without login using encrypted token.
*/
Route::get('/payment/confirm', [Payment::class, 'confirmTransfer'])->name('payment.confirm');
Route::post('/payment/confirm/upload', [Payment::class, 'uploadTransferProof'])->name('payment.confirm.upload');
Route::get('/payment/confirm/quotation', [Payment::class, 'confirmQuotationPdf'])->name('payment.confirm.quotation');
/*
|--------------------------------------------------------------------------
| LaravelLocalization
|--------------------------------------------------------------------------
|
*/
Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => [ 'localeSessionRedirect', 'localizationRedirect', 'localeViewPath' ]
],
function () {
    Route::get('/register', [RegisterController::class, 'chooseRole'])->name('register');
    Auth::routes();

    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/about-us', [HomeController::class, 'aboutUs']);
    Route::get('/articles', [HomeController::class, 'articles'])->name('articles.index');
    Route::get('/articles/{slug}', [HomeController::class, 'articleShow'])->name('articles.show');

    Route::get('search', [SearchController::class, 'search']);
    Route::get('speakers', [Speakers::class, 'index']);
    Route::post('/speakers', [Speakers::class, 'index'])->name('speakers');

    Route::get('/speakers', [Speakers::class, 'index'])->name('speakers');
    Route::post('/speakers', [Speakers::class, 'search'])->name('speakers.search');
    Route::get('/speakers/{slug}', [Speakers::class, 'show'])->name('speakers.show');
    Route::get('/topics-by-category/{categoryId}', [Speakers::class, 'getTopicsByCategory']);
    Route::get('/package-program', [PackageProgram::class, 'index'])->name('package-programs');
    Route::get('/package-program/{slug}', [PackageProgram::class, 'detail'])->name('package-program');
    Route::get('/package-program/speaker/{speakerName}', [PackageProgram::class, 'listBySpeaker'])->name('package-program.speaker');
    Route::get('/get-package/{eventId}', [PackageProgram::class, 'getPackage']);
    Route::get('/event-planner', [EventPlanner::class, 'index'])->name('event-planner.index');
    Route::post('/validate', [EventPlanner::class, 'validateData'])->name('event-planner.validate');
    Route::post('/store', [EventPlanner::class, 'store'])->name('event-planner.store');
    Route::get('/template-email', [EventPlanner::class, 'templateEmail']);

    Route::get('Contact_us', [HomeController::class, 'Contacts']);
    Route::get('FAQ', [HomeController::class, 'FAQ']);

    Route::get('/register/personal', [RegisterController::class, 'showPersonalForm'])->name('register.personal');
    Route::get('/register/agent', [RegisterController::class, 'showAgentForm'])->name('register.agent');
    Route::get('/register/company', [RegisterController::class, 'showCompanyForm'])->name('register.company');
    Route::get('/register/admin', [RegisterController::class, 'showAdminForm'])->name('register.admin');

    Route::post('/register/user', [RegisterController::class, 'registerUser'])->name('register.user.submit');
    Route::post('/register/personal', [RegisterController::class, 'registerPersonal'])->name('register.personal.submit');
    Route::post('/register/agent', [RegisterController::class, 'registerAgent'])->name('register.agent.submit');
    Route::post('/register/company', [RegisterController::class, 'registerCompany'])->name('register.company.submit');
    Route::post('/register/admin', [RegisterController::class, 'registerAdmin'])->name('register.admin.submit');

    Route::get('/profile', [UserProfile::class, 'profile'])->middleware(['auth', 'redirectAdminFromProfile', 'customRole:user'])->name('user.profile');
    Route::post('/update-profile', [UserProfile::class, 'updateProfile'])->middleware('customRole:user')->name('user.update-profile');
    Route::post('/update-photo', [UserProfile::class, 'updatePhoto'])->middleware('customRole:user')->name('user.update-photo');
    Route::get('/my-reservation', [UserProfile::class, 'myReservation'])->middleware('customRole:user')->name('user.reservation');
    Route::get('/reservation-detail/{eventId}', [UserProfile::class, 'reservationDetail'])->middleware('customRole:user')->name('user.reservation-detail');
    Route::get('/update-reservation/{eventId}', [UserProfile::class, 'updateReservation'])->middleware('customRole:user')->name('user.update-reservation');
    Route::post('/save-update', [EventPlanner::class, 'saveUpdate'])->middleware('customRole:user')->name('event-planner.save-update');

    Route::get('/payment/transfer/{eventId}', [Payment::class, 'transferMethod'])->middleware('customRole:user')->name('payment.transfer');
    Route::post('/payment/upload', [Payment::class, 'uploadPayment'])->middleware('customRole:user')->name('payment.upload');
    Route::get('/payment/quotation/{eventId}', [Payment::class, 'quotationMethod'])->middleware('customRole:user')->name('payment.quotation');
    Route::post('/payment/generate-quotation', [Payment::class, 'generateQuotation'])->middleware('customRole:user')->name('payment.generate-quotation');
    Route::get('/download/quotation/{eventId}', [Payment::class, 'downloadQuotation'])->middleware('customRole:user')->name('download.quotation');
});
/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
|
*/
Route::group(['middleware' => ['isVerified']], function () {
    Route::get('email-verification/error', [\App\Http\Controllers\Auth\RegisterController::class, 'getVerificationError']);
    Route::get('email-verification/check/{token}', [\App\Http\Controllers\Auth\RegisterController::class, 'getVerification']);
});
/*
|--------------------------------------------------------------------------
| missing RETURN 404 PAGE Route
|--------------------------------------------------------------------------
|
*/
Route::get('missing', function () {
    return view('404');
});
/*
|--------------------------------------------------------------------------
| resource
|--------------------------------------------------------------------------
|
*/

/**
* Show the middleware dashboard Super-Admin.
*
* @return \Illuminate\Contracts\Support\Renderable
*/
// Route untuk Admin
Route::group(['middleware' => ['auth', 'customRole:Admin']], function () {
    Route::get('/admin', [Dashboard::class, 'index']);
    Route::get('Dashboard/Reservations/{id}/detail', [Reservations::class, 'detail'])->name('Reservations.detail');
    Route::post('Dashboard/Reservations/{id}/approve', [Reservations::class, 'approve'])->name('Reservations.approve');
    Route::post('Dashboard/Reservations/{id}/complete', [Reservations::class, 'complete'])->name('Reservations.complete');
    Route::post('Dashboard/Reservations/{id}/reject', [Reservations::class, 'reject'])->name('Reservations.reject');
    Route::resource('Dashboard/Reservations', 'Dashboard\Reservations')->names('Reservations');
    // Route::resource('Dashboard/Statuses','Dashboard\Statuses');
    Route::resource('Dashboard/Settings', 'Dashboard\Settings')->names('Settings');
    Route::resource('Dashboard/Users', 'Dashboard\Users')->names('Users');
    Route::resource('Dashboard/Messages', Messages::class)->names('Messages');
    Route::resource('Dashboard/AdSense', AdSenses::class)->names('AdSense');
    Route::resource('Dashboard/Instagrams', Instagrams::class)->names('Instagrams');
    Route::resource('Dashboard/Testimonials', 'Dashboard\Testimonials')->names('Testimonials');

    Route::resource('Dashboard/Articles', 'Dashboard\Articles')->names('Articles');

    Route::get('Dashboard/About', [AboutController::class, 'edit'])->name('About.edit');
    Route::put('Dashboard/About', [AboutController::class, 'updateMain'])->name('About.updateMain');

    Route::post('Dashboard/About/story', [AboutController::class, 'storeStory'])->name('About.storeStory');
    Route::get('Dashboard/About/story/{id}/edit', [AboutController::class, 'editStory'])->name('About.editStory');
    Route::put('Dashboard/About/story/{id}', [AboutController::class, 'updateStory'])->name('About.updateStory');
    Route::delete('Dashboard/About/story/{id}', [AboutController::class, 'destroyStory'])->name('About.destroyStory');

    Route::post('Dashboard/About/testimonial', [AboutController::class, 'storeTestimonial'])->name('About.storeTestimonial');
    Route::get('Dashboard/About/testimonial/{id}/edit', [AboutController::class, 'editTestimonial'])->name('About.editTestimonial');
    Route::put('Dashboard/About/testimonial/{id}', [AboutController::class, 'updateTestimonial'])->name('About.updateTestimonial');
    Route::delete('Dashboard/About/testimonial/{id}', [AboutController::class, 'destroyTestimonial'])->name('About.destroyTestimonial');
});

// Route untuk Admin, Agent dan Company (Speakers, Package, History)
Route::group(['middleware' => ['auth', 'customRole:Agent,Company,Admin']], function () {
    Route::resource('Dashboard/SpeakerControllers','Dashboard\SpeakerControllers');
    Route::post('Dashboard/SpeakerControllers/upload-image', [\App\Http\Controllers\Dashboard\SpeakerControllers::class, 'uploadImage'])->name('speaker.upload.image');
});

// Route untuk Personal, Agent, Company, dan Admin (Package Program, History)
Route::group(['middleware' => ['auth', 'customRole:Personal,Agent,Company,Admin']], function () {
    Route::post('Dashboard/EventControllers/{slug}', [EventControllers::class, 'update'])->name('EventControllers.update.post');
    Route::resource('Dashboard/EventControllers','Dashboard\EventControllers');
    Route::resource('Dashboard/HistoryControllers','Dashboard\HistoryControllers');
});

// Route untuk Semua Role
Route::group(['middleware' => ['auth', 'customRole:Personal,Agent,Company,Admin']], function () {
    Route::resource('Dashboard/TopicControllers','Dashboard\TopicControllers');
    Route::resource('Dashboard/CategoryControllers','Dashboard\CategoryControllers');
});
