<?php

use App\Http\Controllers\Admin\crudPretest as crs;
use App\Http\Controllers\Admin\crudPosttest as cry;
use App\Http\Controllers\Admin\exportNilaiPdf;
use App\Http\Controllers\Admin\updateSiswa;
use App\Http\Controllers\Registration\siswa as RegistrationSiswa;
use Illuminate\Support\Facades\Route;
use App\Livewire\Registration\Siswa;
use App\Livewire\Siswa\Home;
use App\Livewire\Siswa\Materi\ArCerebellum;
use App\Livewire\Siswa\Materi\ArKanan;
use App\Livewire\Siswa\Materi\ArKiri;
use App\Livewire\Siswa\Materi\ArUtuh;
use App\Livewire\Siswa\Materi\VrCerebellum;
use App\Livewire\Siswa\Materi\VrKanan;
use App\Livewire\Siswa\Materi\VrKiri;
use App\Livewire\Siswa\Materi\VrUtuh;
use App\Livewire\Siswa\PreTest\Main;
use App\Livewire\Siswa\PreTest\Stage;
use App\Livewire\Siswa\PreTest\Chatr;
use App\Livewire\Registration\Admin;
use App\Http\Controllers\Registration\admin as AdminController;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\Pretest;
use App\Livewire\Registration\RequestAdmin as RequestAdminController;
use App\Http\Controllers\Registration\requestAdmin;
use App\Livewire\Superadmin\Dashboard as darq;
use App\Livewire\Registration\LoginSuperadmin;
use App\Http\Controllers\Registration\SAdmin;
use App\Livewire\SuperAdmin\PermintaanAdmin;
use App\Http\Controllers\Registration\approvalAdmin;
use App\Http\Controllers\SuperAdmin\exportMySQL;
use App\Http\Controllers\SuperAdmin\printDetailSekolah;
use App\Livewire\Admin\Posttest;
use App\Http\Controllers\Users\pretest as pre1test;
use App\Livewire\Admin\ChatControl;
use App\Livewire\Admin\ManagemetUsers;
use App\Livewire\Siswa\Posttest\Chatr as PosttestChatr;
use App\Livewire\Siswa\Posttest\Main as PosttestMains;
use App\Livewire\SuperAdmin\DataSekolah;
use App\Livewire\SuperAdmin\DetailSekolah;
use \App\Livewire\Siswa\Posttest\Stage as lorem;
use App\Livewire\SuperAdmin\ChatCtrl;
use App\Http\Controllers\GoogleController;
use App\Livewire\Siswa\KodeUnik;
use App\Livewire\SuperAdmin\Posttestcr;
use App\Livewire\SuperAdmin\Pretestcr;

Route::view('/', 'welcome')->name('welcome');

Route::get('/kodeunik/required', KodeUnik::class)->name('siswa.kodeunik');
Route::get('auth/google', [GoogleController::class, 'redirect']);
Route::get('auth/google/callback', [GoogleController::class, 'callback']);
Route::post('auth/google/kodeunik/required', [GoogleController::class, 'kodeUnikStore'])->name('auth.kodeunik.store');

Route::get('/register-siswa', Siswa::class)->name('register.siswa');
Route::get('/register', [RegistrationSiswa::class, 'showForm'])->name('register');
Route::post('/register-siswa', [RegistrationSiswa::class, 'register'])->name('register.siswa.submit');
Route::get('/admin/login', Admin::class)->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');
Route::get('/requestadmin', RequestAdminController::class)->name('request.admin');
Route::post('/adminrequests.store', [RequestAdmin::class, 'store'])->name('admin-requests.store');
Route::get('/superadmin/login', LoginSuperadmin::class)->name('superadmin.login');
Route::post('/superadmin/login/n1', [SAdmin::class, 'login'])->name('superadmin.login.submit');


Route::middleware(['auth', 'role:superadmin'])->group(function () {
    Route::get('/superadmin/pretest/crud', Pretestcr::class)->name('superadmin.pretest');
    Route::get('/superadmin/posttest/crud', Posttestcr::class)->name('superadmin.posttest');
    Route::get('/superadmin/chatctrl', ChatCtrl::class)->name('superadmin.chat');
    Route::get('/superadmin/manageSekolah', DataSekolah::class)->name('superadmin.data.sekolah');
    Route::get('/superadmin/sekolah/{id}', DetailSekolah::class)->name('superadmin.sekolah.detail');
    Route::get('/superadmin/sekolah/{id}/print', [printDetailSekolah::class, 'printPdf'])->name('superadmin.sekolah.print');
    Route::get('/superadmin/export/sql', [exportMySQL::class, 'export'])->name('superadmin.export.sql');
    Route::get('/superadmin/dashboard', darq::class)->name('superadmin.dashboard');
    Route::get('/superadmin/permintaanadmin', PermintaanAdmin::class)->name('superadmin.permintaanadmin');
    Route::post('/superadmin/permintaanadmin/kick/{id}', [approvalAdmin::class, 'kick'])->name('superadmin.permintaanadmin.kick');
    Route::post('/superadmin/permintaanadmin/approve/{id}', [approvalAdmin::class, 'approve'])->name('superadmin.permintaanadmin.approve');
    Route::post('/superadmin/permintaanadmin/reject/{id}', [approvalAdmin::class, 'reject'])->name('superadmin.permintaanadmin.reject');
});

Route::middleware(['auth', 'role:admin,superadmin'])->group(function () {
    Route::get('/admin/dashboard', Dashboard::class)->name('admin.dashboard');
    Route::get('/admin/pretest', Pretest::class)->name('admin.pretest');
    Route::post('/admin/pretest/soal', [crs::class, 'store'])->name('soal.store');
    Route::put('/admin/soal/{id}', [crs::class, 'update'])->name('soal.update');
    Route::delete('/admin/soal/{id}', [crs::class, 'destroy'])->name('soal.destroy');
    Route::delete('/admin/users/{id}', [updateSiswa::class, 'destroy'])->name('admin.users.destroy');
    Route::post('/admin/resetpretest/{userId}', [updateSiswa::class, 'resetPretest'])->name('admin.resetPretest');
    Route::post('/admin/resetposttest/{userId}', [updateSiswa::class, 'resetPosttest'])->name('admin.resetPosttest');
    Route::get('/admin/posttest', Posttest::class)->name('admin.posttest');
    Route::post('/admin/posttest/soal', [cry::class, 'store'])->name('posttest.store');
    Route::put('/admin/posttest/soal/{id}', [cry::class, 'update'])->name('posttest.update');
    Route::delete('/admin/posttest/soal/{id}', [cry::class, 'destroy'])->name('posttest.destroy');
    Route::post('/admin/passing-score/update', [updateSiswa::class, 'updateKKM'])->name('admin.passingScore.update');
    Route::get('/admin/managementUsers', ManagemetUsers::class)->name('management.users');
    Route::get('/admin/chat/control', ChatControl::class)->name('admin.chat');
    Route::get('/admin/exportNilai', [exportNilaiPdf::class, 'cetakPdf'])->name('export.nilai.pdf');
});

Route::middleware(['auth', 'role:siswa,admin,superadmin'])->group(function () {
    Route::get('/home', Home::class)->name('home');
    Route::post('/logout', [RegistrationSiswa::class, 'logout'])->name('logout');
    Route::redirect('/otak3d', '/otak3d/utuh')->name('otak3d');
    Route::get('/otak3d/utuh', VrUtuh::class);
    Route::get('/otak3d/otakkanan', VrKanan::class)->name('otakkanan');
    Route::get('/otak3d/otakkiri', VrKiri::class)->name('otakkiri');
    Route::get('/otak3d/otakcerebellum', VrCerebellum::class)->name('otakcerebellum');
    Route::get('/otak3d/utuh/AR', ArUtuh::class)->name('otak3dAR');
    Route::get('/otak3d/otakkanan/AR', ArKanan::class)->name('otakkananAR');
    Route::get('/otak3d/otakkiri/AR', ArKiri::class)->name('otakkiriAR');
    Route::get('/otak3d/otakcerebellum/AR', ArCerebellum::class)->name('otakcerebellumAR');
    Route::get('/pretest', Stage::class)->name('pretest');
    Route::get('/pretest/soal', Main::class)->name('pretest.main');
    Route::post('/pretest/submit', [pre1test::class, 'store'])->name('pretestsubmit');
    Route::get('/pretest/hasil', Chatr::class)->name('pretestchat');
    Route::get('/posttest', lorem::class)->name('posttest');
    Route::get('/posttest/main', PosttestMains::class)->name('posttest.main');
    Route::get('/posttest/finish', PosttestChatr::class)->name('posttestchat');
});

Route::redirect('/dashboard', '/home')
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__ . '/auth.php';
