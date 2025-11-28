<?php

use App\Http\Controllers\api\AbsensiKehadiran;
use App\Http\Controllers\api\auth\authController;
use App\Http\Controllers\api\auth\loginController;
use App\Http\Controllers\api\holidays\holidayController;
use App\Http\Controllers\api\pengajuan_absen\pengajuan_absenController;
use App\Http\Controllers\api\pengajuan_lembur\pengajuan_lemburController;
use App\Http\Controllers\api\userskaryawan\usersKaryawanController;
use App\Http\Controllers\api\presensi\CheckInController;
use App\Http\Controllers\api\presensi\CheckOutController;
use App\Http\Controllers\api\ManagerAbsensi;
use App\Http\Controllers\api\ShiftController;
use App\Http\Controllers\api\UpdateAbsensiController;
use App\Http\Controllers\api\UpdateKaryawan;
use App\Http\Controllers\api\UploadFotoController;
use App\Livewire\AddEmployee;
use App\Livewire\AllEmployee;
use App\Livewire\DetailKaryawan;
use App\Livewire\EditJamKerja;
use App\Livewire\InputJamKerja;
use App\Livewire\KelolaJamKerja;
use App\Livewire\KelolaKantor;
use App\Livewire\RekapLembur;
use App\Livewire\TambahJamKerja;
use App\Http\Controllers\api\presensi\PresensiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::options('/{any}', function () {
    return response()->json([], 200);
})->where('any', '.*');

Route::get('/all-employee', [AllEmployee::class, 'allEmployeeApi'])->name('all-employee');

Route::post('/tambah-karyawan', [AddEmployee::class, 'createKaryawanApi'])->name('tambah-karyawan');

Route::middleware('auth:sanctum')->get('/detail-karyawan', [DetailKaryawan::class, 'detailKaryawanApi'])->name('detail-karyawan');

Route::middleware('auth:sanctum')->put('/update-karyawan', [UpdateKaryawan::class, 'updateKaryawanApi'])->name('update-karyawan');

Route::get('/kelola-jam-kerja', [KelolaJamKerja::class, 'getJamKerja'])->name('kelola-jam-kerja');

Route::post('/tambah-jam-kerja', [TambahJamKerja::class, 'tambahJamKerjaApi'])->name('tambah-jam-kerja');

Route::put('/edit-jam-kerja-utama/{id}', [EditJamKerja::class, 'updateJamKerjaApi'])->name('edit-jam-kerja-utama');

Route::get('/jam-kerja-karyawan/{id}', [InputJamKerja::class, 'getJamKerjaKaryawan'])->name('jam-kerja-karyawan');

Route::get('/all-users', [AllEmployee::class, 'getAllUsers'])->name('all-users');

//auth
Route::post('/login', [authController::class, 'login']);
Route::post('/register', [authController::class, 'register']);
Route::middleware('auth:sanctum')->post('/change-password', [authController::class, 'changePassword']);
Route::post('/delete/{id}', [authController::class, 'delete']);

Route::middleware('auth:sanctum')->get('/check-auth', function (Request $request) {
    dd($request->user());
});
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);

Route::middleware('auth:sanctum')->get('/absensi/{status}', [pengajuan_absenController::class, 'getByStatus']);

Route::middleware('auth:sanctum')->get('/lembur/{status}', [pengajuan_lemburController::class, 'getByStatus']);

Route::middleware('auth:sanctum')->get('/lembur-count', [pengajuan_lemburController::class, 'countTotalHour']);

Route::middleware('auth:sanctum')->get('/lembur-manager', [pengajuan_lemburController::class, 'getLemburByManager']);

//users karyawan -> karyawan untuk login
Route::apiResource('/users', usersKaryawanController::class);

//hari libur
Route::apiResource('/holiday', holidayController::class);

//pengajuan absen
Route::middleware('auth:sanctum')->apiResource('/p-absen', pengajuan_absenController::class);

// get kategori absensi
Route::get('/kategori-absensi', [pengajuan_absenController::class, 'getKategoriAbsensi'])->name('kategori-absensi');

// Route::get('/absensi/{status}', [pengajuan_absenController::class, 'getByStatus'])->name('p-absen.status');

Route::middleware('auth:sanctum')->get('/absensi/count/{status}', [pengajuan_absenController::class, 'countByStatus'])->name('p-absen.count');

//pengajuan lembur
// Route::apiResource('/p-lembur', pengajuan_lemburController::class);
Route::middleware('auth:sanctum')->post('/tambah-lembur', [pengajuan_lemburController::class, 'createLembur']);

Route::get('/detail-lembur/{id}', [pengajuan_lemburController::class, 'getDetailLembur'])->name('detail-lembur');

// Route::post('/absen-kehadiran',[AbsensiKehadiran::class, 'tambahKehadiran'])->name('absen-kehadiran');

Route::get('/rekap-lembur', [RekapLembur::class, 'getDataLemburApi'])->name('rekap-lembur');

Route::middleware('auth:sanctum')->get('/presensi-today', [PresensiController::class, 'getPresensiToday']);

Route::middleware('auth:sanctum')->get('/presensi-month', [PresensiController::class, 'getPresensiThisMonth']);

Route::middleware('auth:sanctum')->get('/absensi-manager/{status}', [ManagerAbsensi::class, 'filterStatusAbsensi']);

Route::post('/presensi', [PresensiController::class, 'addAttendanceApi'])->name('add-presensi')->withoutMiddleware('auth:sanctum');

// Route::post('/check-in', [CheckInController::class, 'addCheckInApi'])->name('check-in')->withoutMiddleware('auth:sanctum');

Route::middleware('auth:sanctum')->post('/check-in', [CheckInController::class, 'addCheckInApi']);

Route::middleware('auth:sanctum')->put('/check-out', [CheckOutController::class, 'checkOutApi']);

// Route::put('/check-out', [CheckOutController::class, 'checkOutApi'])->name('check-out')->withoutMiddleware('auth:sanctum');

Route::get('/kalender-presensi', [PresensiController::class, 'getMonthlyCalendar'])->withoutMiddleware('auth:sanctum');

Route::middleware('auth:sanctum')->get('/shift-karyawan', [ShiftController::class, 'getShift']);

Route::middleware('auth:sanctum')->get('/absensi-manager', [ManagerAbsensi::class, 'getAbsensiByManager']);

Route::put('/update-status-absensi', [pengajuan_absenController::class, 'apiUpdateStatus'])->name('update-status-absensi');

Route::get('/detail-absensi/{id}', [pengajuan_absenController::class, 'getDetailAbsensi'])->name('detail-absensi');

Route::post('/upload-foto-karyawan', [UploadFotoController::class, 'uploadFoto'])->withoutMiddleware('auth:sanctum');

Route::put('/update-absensi-status/{id}', [UpdateAbsensiController::class, "updateAbsensi"])->withoutMiddleware('auth:sanctum');
