<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CreativeArchiveExportController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmailVerificationController;
use App\Http\Controllers\LayoutservicesController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PhotoArchiveExportController;
use App\Http\Controllers\PhotographyController;
use App\Http\Controllers\ProductionservicesController;
use App\Http\Controllers\PublishingserviceController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RequestHistoryController;
use App\Http\Controllers\RequestTrackingController;
use App\Http\Controllers\SecureFileController;
use App\Http\Controllers\SocialmediaController;
use App\Http\Controllers\SocmedArchiveExportController;
use App\Http\Controllers\SoftcopyController;
use App\Http\Controllers\TrademarkRequestController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UzpostController;
use App\Http\Controllers\UzprController;
use App\Http\Controllers\VideoController;
use App\Models\Departments;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| 1. Public routes (no login needed)
|--------------------------------------------------------------------------
*/

// Landing page: anyone can open it
Route::get('/', fn () => view('landingpage.index', [
    'departments' => Departments::orderBy('code')->get(),
]))->name('landing');

// Public request forms: max 10 submissions per minute per visitor
Route::prefix('request')->name('request.')->middleware('throttle:10,1')->group(function () {
    Route::post('/socmed',     [SocialmediaController::class, 'store'])->name('socmed');
    Route::post('/layout',     [LayoutservicesController::class, 'store'])->name('layout');
    Route::post('/production', [ProductionservicesController::class, 'store'])->name('production');
    Route::post('/trademark',  [TrademarkRequestController::class, 'store'])->name('trademark');
    Route::post('/softcopy',   [SoftcopyController::class, 'store'])->name('softcopy');
});

// Public status lookup by reference number
Route::get('/track', [RequestTrackingController::class, 'show'])
    ->middleware('throttle:10,1')
    ->name('track');

// Recover lost reference numbers (email + last name)
Route::post('/track/recover', [RequestTrackingController::class, 'recover'])
    ->middleware('throttle:5,1')
    ->name('track.recover');

// Login: only for people who are NOT logged in yet
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('login');

    // throttle = max 10 tries per minute, to slow down password guessing
    Route::post('/login', [LoginController::class, 'authenticate'])
        ->middleware('throttle:10,1')
        ->name('login.store');
});

// Keep the old URL working
Route::redirect('/admin-login', '/login');

/*
|--------------------------------------------------------------------------
| 2. Logged-in routes
|--------------------------------------------------------------------------
| Everything below needs a login. "role:..." limits a group to certain user
| types (admin and superadmin can always open everything).
*/

// Logged in, but the email does not have to be verified yet
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'send'])
        ->middleware('throttle:6,1')->name('verification.send');
});

// Logged in AND email verified: everything else lives here
Route::middleware(['auth', 'verified'])->group(function () {

    // ----- Any logged-in user -----
    // Request history (role -> forms is checked inside the controller)
    Route::get('/requests/{requestId}/history', [RequestHistoryController::class, 'show'])
        ->where('requestId', '[A-Za-z0-9]{1,20}')->middleware('throttle:60,1')->name('requests.history');
    // Uploaded files: role is checked inside the controller (folder by folder)
    Route::get('/files/{folder}/{filename}', [SecureFileController::class, 'show'])
        ->middleware('throttle:120,1')->name('files.show');
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.home');
    Route::get('/admin/account', [AccountController::class, 'dashboard'])->name('admin.account');
    Route::put('/admin/account', [AccountController::class, 'updateBasic'])->name('admin.account.update');
    Route::get('/admin/account/edit-profile', [AccountController::class, 'editprofile'])->name('admin.account.edit-profile');
    Route::put('/admin/account/edit-profile', [AccountController::class, 'updateProfile'])->name('admin.account.update-profile');
    Route::get('/admin/account/edit-profile/password', [AccountController::class, 'editprofilepassword'])->name('admin.account.edit-password');
    Route::put('/admin/account/edit-profile/password', [AccountController::class, 'updatePassword'])->name('admin.account.update-password');

    // ----- Reports (form list is scoped to the account's role) -----
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/print', [ReportController::class, 'printView'])->name('reports.print');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');

    // ----- Notifications (any logged-in user, scoped to their own account) -----
    // Read state is per account: these never touch a shared flag.
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/feed', [NotificationController::class, 'feed'])->name('notifications.feed');
    Route::get('/notifications/count', [NotificationController::class, 'count'])->name('notifications.count');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.readAll');

    Route::prefix('notifications/{key}')
        ->where(['key' => '[A-Za-z0-9_\-]+:[A-Za-z0-9_\-]+'])
        ->group(function () {
            Route::post('/read', [NotificationController::class, 'read'])->name('notifications.read');
            Route::get('/open', [NotificationController::class, 'open'])->name('notifications.open');
            Route::get('/', [NotificationController::class, 'show'])->name('notifications.show');
        });

    // ----- Content team: social media, photography, video -----
    // Export: content admin only (the role middleware always lets admin/superadmin in)
    Route::middleware('role:content_admin')->group(function () {
        Route::get('/photography/export', PhotoArchiveExportController::class)->name('photo.export');
    });

    // Creative team archives: creative admin only (the role middleware always lets admin/superadmin in)
    Route::middleware('role:creative_admin')->group(function () {
        Route::get('/layoutservices/archive/export', CreativeArchiveExportController::class)
            ->defaults('service', 'layout')->name('layout.export');
        Route::get('/productionservices/archive/export', CreativeArchiveExportController::class)
            ->defaults('service', 'production')->name('production.export');
        Route::get('/uzpost/archive/export', CreativeArchiveExportController::class)
            ->defaults('service', 'uzpost')->name('uzpost.export');
        Route::get('/uzpr/archive/export', CreativeArchiveExportController::class)
            ->defaults('service', 'uzpr')->name('uzpr.export');
    });

    Route::middleware('role:content_team,content_admin,creative_admin,creative_team')->group(function () {
        // social media request
        Route::get('/socmed/dashboard', [SocialmediaController::class, 'dashboard'])->name('socmed.home');
        Route::get('/socmed/archive/export', SocmedArchiveExportController::class)->name('socmed.export');
        Route::post('/socmed/dashboard/store', [SocialmediaController::class, 'store'])->name('socmed.store');
        Route::put('/socmed/dashboard/update/{request_id}', [SocialmediaController::class, 'update'])->name('socmed.update');
        Route::delete('/socmed/dashboard/delete/{request_id}', [SocialmediaController::class, 'destroy'])->name('socmed.destroy');

        // photography
        Route::get('/photography/dashboard', [PhotographyController::class, 'dashboard'])->name('photo.home');
        Route::post('/photography/dashboard/store', [PhotographyController::class, 'store'])->name('photo.store');
        Route::put('/photography/dashboard/update/{request_id}', [PhotographyController::class, 'update'])->name('photo.update');
        Route::put('/photography/dashboard/taketask/{request_id}', [PhotographyController::class, 'taketask'])->name('photo.taketask');
        Route::delete('/photography/dashboard/delete/{request_id}', [PhotographyController::class, 'destroy'])->name('photo.destroy');

        // video
        Route::get('/videography/dashboard', [VideoController::class, 'dashboard'])->name('video.home');
    });

    // ----- Creative team: layout, production, publishing, uzpost, uzpr -----
    Route::middleware('role:creative_team,creative_admin')->group(function () {
        // layout
        Route::get('/layoutservices/dashboard', [LayoutservicesController::class, 'dashboard'])->name('layout.home');
        Route::post('/layoutservices/dashboard/store', [LayoutservicesController::class, 'store'])->name('layout.store');
        Route::put('/layoutservices/dashboard/update/{request_id}', [LayoutservicesController::class, 'update'])->name('layout.update');
        Route::put('/layoutservices/dashboard/taketask/{request_id}', [LayoutservicesController::class, 'taketask'])->name('layout.taketask');
        Route::put('/layoutservices/dashboard/assigntask/{request_id}', [LayoutservicesController::class, 'assignTask'])
            ->middleware('role:creative_admin')->name('layout.assignTask');
        Route::post('/layoutservices/dashboard/mark-sent/{request_id}', [LayoutservicesController::class, 'markAsSent']);
        Route::put('/layoutservices/dashboard/mark-done/{request_id}', [LayoutservicesController::class, 'markasDone'])->name('layout.done');
        Route::post('/admin/layoutservices/mark-denied/{request_id}', [LayoutservicesController::class, 'markAsDenied']);
        Route::delete('/layoutservices/dashboard/delete/{request_id}', [LayoutservicesController::class, 'destroy'])->name('layout.destroy');

        // production
        Route::get('/productionservices/dashboard', [ProductionservicesController::class, 'dashboard'])->name('production.home');
        Route::post('/productionservices/dashboard/store', [ProductionservicesController::class, 'store'])->name('production.store');
        Route::put('/productionservices/dashboard/update/{request_id}', [ProductionservicesController::class, 'update'])->name('production.update');
        Route::put('/productionservices/dashboard/taketask/{request_id}', [ProductionservicesController::class, 'taketask'])->name('production.taketask');
        Route::put('/productionservices/dashboard/assigntask/{request_id}', [ProductionservicesController::class, 'assignTask'])
            ->middleware('role:creative_admin')->name('production.assignTask');
        Route::post('/productionservices/dashboard/mark-sent/{request_id}', [ProductionservicesController::class, 'markAsSent']);
        Route::put('/productionservices/dashboard/mark-done/{request_id}', [ProductionservicesController::class, 'markasDone'])->name('production.done');
        Route::post('/admin/productionservices/mark-denied/{request_id}', [ProductionservicesController::class, 'markAsDenied'])->name('production.denied') ;
        Route::delete('/productionservices/dashboard/delete/{request_id}', [ProductionservicesController::class, 'destroy'])->name('production.destroy');

        // publishing
        Route::get('/publishingservices/dashboard', [PublishingserviceController::class, 'dashboard'])->name('publishing.home');

        // uzpost
        Route::get('/uzpost/dashboard', [UzpostController::class, 'dashboard'])->name('uzpost.home');
        Route::post('/uzpost/dashboard/store', [UzpostController::class, 'store'])->name('uzpost.store');
        Route::put('/uzpost/dashboard/update/{request_id}', [UzpostController::class, 'update'])->name('uzpost.update');
        Route::put('/uzpost/dashboard/taketask/{request_id}', [UzpostController::class, 'taketask'])->name('uzpost.taketask');
        Route::put('/uzpost/dashboard/assigntask/{request_id}', [UzpostController::class, 'assignTask'])
            ->middleware('role:creative_admin')->name('uzpost.assignTask');
        Route::post('/uzpost/dashboard/mark-sent/{request_id}', [UzpostController::class, 'markAsSent'])
            ->name('uzpost.sent');
        Route::put('/uzpost/dashboard/mark-done/{request_id}', [UzpostController::class, 'markasDone'])
            ->name('uzpost.done');
        Route::post('/admin/uzpost/mark-denied/{request_id}', [UzpostController::class, 'markAsDenied'])
            ->name('uzpost.denied');

        // uzpr
        Route::get('/uzpr/dashboard', [UzprController::class, 'dashboard'])->name('uzpr.home');
        Route::post('/uzpr/dashboard/store', [UzprController::class, 'store'])->name('uzpr.store');
        Route::put('/uzpr/dashboard/update/{request_id}', [UzprController::class, 'update'])->name('uzpr.update');
        Route::put('/uzpr/dashboard/taketask/{request_id}', [UzprController::class, 'taketask'])->name('uzpr.taketask');
        Route::put('/uzpr/dashboard/assigntask/{request_id}', [UzprController::class, 'assignTask'])
            ->middleware('role:creative_admin')->name('uzpr.assignTask');
        Route::post('/uzpr/dashboard/mark-sent/{request_id}', [UzprController::class, 'markAsSent'])
            ->name('uzpr.sent');
        Route::put('/uzpr/dashboard/mark-done/{request_id}', [UzprController::class, 'markasDone'])
            ->name('uzpr.done');
        Route::post('/admin/uzpr/mark-denied/{request_id}', [UzprController::class, 'markAsDenied'])
            ->name('uzpr.denied');
    });

    // ----- Yearbook team: soft copy requests -----
    Route::middleware('role:yearbook_team')->group(function () {
        Route::get('/softcopyrequest/dashboard', [SoftcopyController::class, 'dashboard'])->name('softcopy.home');
        Route::post('/softcopyrequest/dashboard/store', [SoftcopyController::class, 'store'])->name('softcopy.store');
        Route::post('/admin/softcopy/mark-sent/{id}', [SoftcopyController::class, 'markAsSent']);
        Route::post('/admin/softcopy/mark-denied/{id}', [SoftcopyController::class, 'markAsDenied']);
    });

    // ----- Admin only: trademark requests and user management -----
    Route::middleware('role:admin')->group(function () {
        // trademark
        Route::get('/trademarkrequest/dashboard', [TrademarkRequestController::class, 'dashboard'])->name('trademark.home');
        Route::post('/trademarkrequest/store', [TrademarkRequestController::class, 'store'])->name('trademark.store');
        Route::post('/admin/trademarkrequest/mark-sent/{id}', [TrademarkRequestController::class, 'markAsSent']);
        Route::post('/admin/trademarkrequest/mark-denied/{id}', [TrademarkRequestController::class, 'markAsDenied']);

        // users
        Route::get('/user/dashboard', [UserController::class, 'dashboard'])->name('user.table');
        Route::post('/user/dashboard/store', [UserController::class, 'store'])->name('user.store');
        Route::put('/user/dashboard/update/{id}', [UserController::class, 'update'])->name('user.update');
        Route::delete('/user/dashboard/destroy/{id}', [UserController::class, 'destroy'])->name('user.destroy');
        Route::put('/users/dashboard/user-type/{user}', [UserController::class, 'updateUserType'])->name('users.updateType');

        // departments
        Route::get('/departments', [DepartmentController::class, 'index'])->name('departments.index');
        Route::post('/departments', [DepartmentController::class, 'store'])->name('departments.store');
        Route::put('/departments/{department}', [DepartmentController::class, 'update'])->name('departments.update');
        Route::delete('/departments/{department}', [DepartmentController::class, 'destroy'])->name('departments.destroy');
    });
});