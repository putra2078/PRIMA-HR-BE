<?php


use App\Livewire\AddEmployee;
use App\Livewire\AllEmployee;
use App\Livewire\Auth\Page\ForgotPassword;
use App\Livewire\Auth\Page\Login;
use App\Livewire\Auth\Page\Otp;
use App\Http\Controllers\api\UpdateKaryawan;
use App\Livewire\Dashboard;
use App\Livewire\DetailKaryawan;
use App\Livewire\EditJamKerja;
use App\Livewire\EditJamKerjaKaryawan;
use App\Livewire\EditKaryawan;
use App\Livewire\InputJamKerja;
use App\Livewire\KelolaJamKerja;
use App\Livewire\KelolaKantor;
use App\Livewire\Page\HariLibur\Holidays;
use App\Livewire\Page\KelolaJabatan\Jobs;
use App\Livewire\Page\KelolaDivisi\Index as KelolaDivisi;
use App\Livewire\RekapLembur;
use App\Livewire\Page\RekapAbsensi\Index as RekapAbsen;
use App\Livewire\Settings;
use App\Livewire\JamKerja;
use App\Livewire\Page\Dashboard\Kalender;
use App\Livewire\Page\PengajuanAbsen\Index;
use App\Livewire\Page\PengajuanLembur\Index as PengajuanLemburIndex;
use App\Livewire\Page\Presensi\PagePresensi;
use App\Livewire\TambahJamKerja;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use RealRashid\SweetAlert\Facades\Alert;



//auth
Route::get('/login', Login::class)->name('login');
Route::get('/forgot-password', ForgotPassword::class)->name('forgot-password');
Route::get('/otp', Otp::class)->name('otp');



Route::middleware('auth')->group(function () {
    Route::get('/logout', function () {
        Auth::logout();
        return redirect()->route('login');
    });
    //anomaly

    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    
    //presensi
    Route::get('/attendance', PagePresensi::class)->name('presensi');
    
    //kelola hari libur
    Route::get('/holidays', Holidays::class)->name('holidays');
    
    //kelola divisi
    Route::get('/kelola-divisi', KelolaDivisi::class)->name('kelola-divisi');
    //kelola jabatan
    Route::get('/kelola-jabatan', Jobs::class)->name('kelola-jabatan');

    //pengajuan absen
    Route::get('/pengajuan-absen', Index::class)->name('pengajuan-absen');
    //pengajuan lembur
    Route::get('/pengajuan-lembur', PengajuanLemburIndex::class)->name('pengajuan-lembur');
    // settings
    Route::get('/settings', Settings::class);
    
    // ganti bahasa
    Route::post('/settings/change-language', [Settings::class, 'changeLang'])->name('settings.change-language');
    
    
    // employee
    // all employee
    Route::get('/all-employee', AllEmployee::class)->name('all-employee');
    
    // add employee
    Route::get('/add-employee', AddEmployee::class)->name('add-employee');
    
    // jam kerja 
    Route::get('/jam-kerja', JamKerja::class)->name('jam-kerja');
    
    // tambah karyawan
    Route::post('/tambah-karyawan', [AddEmployee::class, 'createKaryawan'])->name('tambah-karyawan');
    
    // update karyawan
    Route::put('/update-karyawan/{id}', [UpdateKaryawan::class, 'updateKaryawan'])->name('update-karyawan');
    
    // delete karyawan
    Route::delete('/hapus-karyawan/{id}', [AllEmployee::class, 'delete'])->name('hapus-karyawan');
    
    // detail karyawan
    Route::get('/detail-karyawan/{id}', DetailKaryawan::class)->name('detail-karyawan');
    //end employee
    
    // rekap absen
    Route::get('/rekap-absen', RekapAbsen::class)->name('rekap-absen');
    Route::get('/export-absensi', [RekapAbsen::class, 'export'])->name('export.absensi');
    Route::get('/day-details', [RekapAbsen::class, 'getDayDetails'])->name('day-details');

    // rekap lembur
    Route::get('/rekap-lembur', RekapLembur::class)->name('rekap-lembur');

    
    // input jam kerja
    Route::get('/input-jam-kerja/{id}', InputJamKerja::class)->name('input-jam-kerja');
    
    Route::post('/tambah-jam-kerja/{id}', [InputJamKerja::class, 'inputJamKerja'])->name('create-jam-kerja');
    
    Route::delete('/hapus-jam-kerja/{id}', [InputJamKerja::class, 'delete'])->name('hapus-jam-kerja');
    
    Route::get('/edit-jam-kerja-karyawan/{id}', EditJamKerjaKaryawan::class)->name('edit-jam-kerja-karyawan');
    
    Route::put('/update-jam-kerja-karyawan/{jamKerjaKaryawan}', [EditJamKerjaKaryawan::class, 'update'])->name('update-jam-kerja-karyawan');
    
    Route::get('/kelola-jam-kerja', KelolaJamKerja::class)->name('kelola-jam-kerja');
    
    Route::delete('/hapus-jam-kerja-utama/{id}', [KelolaJamKerja::class, 'delete'])->name('hapus-jam-kerja-utama');
    
    Route::get('/tambah-jam-kerja-utama', TambahJamKerja::class)->name('tambah-jam-kerja-utama');
    
    Route::post('/create-jam-kerja', [TambahJamKerja::class, 'createJamKerja'])->name('create-jam-kerja');
    
    Route::get('/edit-jam-kerja/{id}', EditJamKerja::class)->name('edit-jam-kerja');
    
    Route::put('/update-jam-kerja-utama/{jamKerjaUtama}', [EditJamKerja::class, 'updateJamKerja'])->name('update-jam-kerja-utama');

    Route::get('/edit_karyawan/{id}', EditKaryawan::class)->name('edit-karyawan');
    
    //rekap absen
    Route::get('/rekap-absen', RekapAbsen::class)->name('rekap-absen');

    Route::get('/', Dashboard::class)->name('dashboard');

    Route::get('/kelola-kantor', KelolaKantor::class)->name('kelola-kantor');

});

