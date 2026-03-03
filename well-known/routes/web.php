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
use App\Http\Controllers\Dashboard\Users;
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
/*
|--------------------------------------------------------------------------
| ImageUploadController
|--------------------------------------------------------------------------
|
*/
Route::group(['middleware' => ['auth','role:Super-Admin']], function () {
Route::get('Dashboard/image/upload', [ImageUploadController::class, 'fileCreate']);
Route::post('Dashboard/image/upload/store', [ImageUploadController::class, 'fileStore']);
Route::post('Dashboard/Audio/upload/store', [ImageUploadController::class, 'AudioStore']);
Route::post('Dashboard/image/delete', [ImageUploadController::class, 'fileDestroy']);
});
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
| LaravelLocalization
|--------------------------------------------------------------------------
|
*/
Route::group([
'prefix' => LaravelLocalization::setLocale(),
'middleware' => [ 'localeSessionRedirect', 'localizationRedirect', 'localeViewPath' ]
],
function () {
Auth::routes();
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about-us', [HomeController::class, 'aboutUs']);
Route::get('/trending/{slug}', [HomeController::class, 'trendingDetail'])->name('trending-topic');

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

Route::get('/register', [RegisterController::class, 'chooseRole'])->name('register.chooseRole');
Route::get('/register/personal', [RegisterController::class, 'showPersonalForm'])->name('register.personal');
Route::get('/register/agent', [RegisterController::class, 'showAgentForm'])->name('register.agent');
Route::get('/register/company', [RegisterController::class, 'showCompanyForm'])->name('register.company');
Route::get('/register/admin', [RegisterController::class, 'showAdminForm'])->name('register.admin');

Route::post('/register/user', [RegisterController::class, 'registerUser'])->name('register.user.submit');
Route::post('/register/personal', [RegisterController::class, 'registerPersonal'])->name('register.personal.submit');
Route::post('/register/agent', [RegisterController::class, 'registerAgent'])->name('register.agent.submit');
Route::post('/register/company', [RegisterController::class, 'registerCompany'])->name('register.company.submit');
Route::post('/register/admin', [RegisterController::class, 'registerAdmin'])->name('register.admin.submit');

Route::get('/profile', [UserProfile::class, 'profile'])->middleware('customRole:user')->name('user.profile');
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

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
|
*/
Route::group(['middleware' => ['isVerified']], function () {
Route::get('email-verification/error', [Auth\RegisterController::class, 'getVerificationError']);
Route::get('email-verification/check/{token}', [Auth\RegisterController::class, 'getVerification']);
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

Route::resource('Cities', Cities::class);
Route::resource('BookEvents', BookEvents::class);
Route::resource('Events', Events::class);
Route::resource('Cat', Categorys::class);
Route::resource('Cities', Cities::class);
Route::resource('Order', Order::class);
Route::resource('Users', viewUsers::class);
Route::resource('Contact', Contact::class);
Route::resource('Comments', Comments::class);
Route::resource('Speakers', Speakers::class);

/**
* Show the middleware dashboard Super-Admin.
*
* @return \Illuminate\Contracts\Support\Renderable
*/
Route::group(['middleware' => ['auth','role:Super-Admin']], function () {
/*
|--------------------------------------------------------------------------
| Web Routes Dashboard
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::get('/admin', [Dashboard::class, 'index']);
Route::resource('Dashboard/Roles','Dashboard\Roles');
Route::resource('Dashboard/Users','Dashboard\Users');
Route::resource('Dashboard/AdSense','Dashboard\AdSenses');
Route::resource('Dashboard/Categories','Dashboard\Categories');
Route::resource('Dashboard/Topics','Dashboard\Topics');
Route::resource('Dashboard/Clients','Dashboard\Clients');
Route::resource('Dashboard/Reservations','Dashboard\Reservations');
Route::resource('Dashboard/Galleries','Dashboard\Galleries');
Route::resource('Dashboard/Instagrams','Dashboard\Instagrams');
Route::resource('Dashboard/Links','Dashboard\Links');
Route::resource('Dashboard/Menus','Dashboard\Menus');
Route::resource('Dashboard/Media','Dashboard\Media');
Route::resource('Dashboard/Statuses','Dashboard\Statuses');
Route::resource('Dashboard/Messages','Dashboard\Messages');
Route::resource('Dashboard/Books','Dashboard\Books');
Route::resource('Dashboard/Posts','Dashboard\Posts');
Route::resource('Dashboard/Seo','Dashboard\Seo');
Route::resource('Dashboard/Settings','Dashboard\Settings');

// Route untuk Agent dan Company
Route::group(['middleware' => ['auth', 'customRole:Agent,Company']], function () {
    Route::resource('Dashboard/SpeakerControllers','Dashboard\SpeakerControllers');
    Route::post('Dashboard/SpeakerControllers/upload-image', [\App\Http\Controllers\Dashboard\SpeakerControllers::class, 'uploadImage'])->name('speaker.upload.image');
});

// Route untuk Personal, Agent, dan Company
Route::group(['middleware' => ['auth', 'customRole:Personal,Agent,Company']], function () {
    Route::resource('Dashboard/EventControllers','Dashboard\EventControllers');
    Route::resource('Dashboard/HistoryControllers','Dashboard\HistoryControllers');
});

// Route untuk Semua Role
Route::group(['middleware' => ['auth', 'customRole:Personal,Agent,Company,Admin']], function () {
    Route::resource('Dashboard/TopicControllers','Dashboard\TopicControllers');
    Route::resource('Dashboard/CategoryControllers','Dashboard\CategoryControllers');
});
});

