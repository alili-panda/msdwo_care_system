<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CaseStatusReportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\socialWorker\socialWorkerDashboardController;
use App\Http\Controllers\admin\AdminDashboardController;
use App\Http\Controllers\admin\userManagementController;
use App\Http\Controllers\admin\caseMonitoringController;
use App\Http\Controllers\admin\caseAssignmentController;
use App\Http\Controllers\admin\referralController;
use App\Http\Controllers\admin\activityLogsController;
use App\Http\Controllers\socialWorker\myCasesController;
use App\Http\Controllers\socialWorker\referralManagementController;
use App\Http\Controllers\client\clientDashboardController;
use App\Http\Controllers\client\caseStatusController;                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                
use App\Http\Controllers\client\uploadFileController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout']);
Route::get('/social-worker/dashboard', [socialWorkerDashboardController::class, 'index'])
    ->name('social-worker.dashboard');


Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
    ->name('admin.dashboard');

Route::get('/admin/userManagement', [userManagementController::class, 'index'])
    ->name('admin.userManagement');

Route::post('/users', [userManagementController::class, 'store'])->name('users.store');

Route::put('/users/{user}', [userManagementController::class, 'update'])->name('users.update');

Route::delete('/users/{user}', [userManagementController::class, 'destroy'])->name('users.destroy');



Route::get('/admin/caseMonitoring', [caseMonitoringController::class, 'index'])
->name('admin.caseMonitoring');

Route::get('/admin/caseAssignment', [caseAssignmentController::class, 'index'])
->name('admin.caseAssignment');
Route::post('/admin/caseAssignment', [caseAssignmentController::class, 'store'])
    ->name('admin.caseAssignment.store');
Route::get('/admin/caseAssignment/create', [myCasesController::class, 'create'])
    ->name('admin.cases.create');
Route::post('/admin/caseAssignment/cases', [myCasesController::class, 'store'])
    ->name('admin.cases.store');
Route::get('/cases/client-emails', [myCasesController::class, 'clientEmails'])
    ->name('cases.client-emails');

Route::get('/admin/referral', [referralController::class, 'index'])
->name('admin.referral');
Route::patch('/admin/referral/{referral}', [referralController::class, 'update'])
    ->whereNumber('referral')->name('admin.referral.update');

Route::get('/admin/reports', [CaseStatusReportController::class, 'admin'])
->name('admin.reports');

// Route::get('/admin/activityLogs', [activityLogsController::class, 'index'])
// ->name('admin.activityLogs');

Route::get('/admin/activityLogs',
    [activityLogsController::class, 'index']
)->name('admin.activityLogs');




Route::get('/social-worker/myCases', [myCasesController::class, 'index'])
->name('social-worker.cases.index');

Route::get('/create', [myCasesController::class, 'create'])->name('social-worker.cases.create');
Route::post('/', [myCasesController::class, 'store'])->name('social-worker.cases.store');
Route::get('/{case}/edit', [myCasesController::class, 'edit'])->whereNumber('case')->name('social-worker.cases.edit');
Route::get('/social-worker/myCases/{case}/documents/{document}', [myCasesController::class, 'downloadDocument'])
    ->whereNumber('case')
    ->where('document', '[a-f0-9-]{36}_[a-z0-9-]+\.(?:pdf|jpe?g|png)')
    ->name('social-worker.cases.documents.download');
Route::post('/social-worker/myCases/{case}/document-requests', [myCasesController::class, 'requestDocument'])
    ->whereNumber('case')->name('social-worker.cases.document-requests.store');
Route::get('/social-worker/myCases/{case}/document-requests/{documentRequest}', [myCasesController::class, 'downloadRequestedDocument'])
    ->whereNumber(['case', 'documentRequest'])->name('social-worker.cases.document-requests.download');
Route::put('/{case}', [myCasesController::class, 'update'])->whereNumber('case')->name('social-worker.cases.update');

Route::get('/social-worker/referralManagement', [referralManagementController::class, 'index'])
->name('social-worker.referralManagement');

Route::get('/social-worker/reportManagement', [CaseStatusReportController::class, 'socialWorker'])
->name('social-worker.reportManagement');

Route::get('/social-worker/myProfile', [ProfileController::class, 'show'])
    ->defaults('role', 'social_worker')->name('social-worker.myProfile');
Route::put('/social-worker/myProfile', [ProfileController::class, 'update'])
    ->defaults('role', 'social_worker')->name('social-worker.myProfile.update');

Route::get('/admin/myProfile', [ProfileController::class, 'show'])
    ->defaults('role', 'admin')->name('admin.myProfile');
Route::put('/admin/myProfile', [ProfileController::class, 'update'])
    ->defaults('role', 'admin')->name('admin.myProfile.update');




Route::get('/client/dashboard', [clientDashboardController::class, 'index'])
->name('client.dashboard');

Route::get('/client/caseStatus', [caseStatusController::class, 'index'])
->name('client.caseStatus');

Route::get('/client/uploadFile', [uploadFileController::class, 'index'])
->name('client.uploadFile');

Route::post('/client/uploadFile', [uploadFileController::class, 'store'])->name('client.uploadFile.store');
Route::delete('/client/uploadFile/{case}/{document}', [uploadFileController::class, 'destroy'])
    ->whereNumber('case')
    ->where('document', '[a-f0-9-]{36}_[a-z0-9-]+\.(?:pdf|jpe?g|png)')
    ->name('client.uploadFile.destroy');
