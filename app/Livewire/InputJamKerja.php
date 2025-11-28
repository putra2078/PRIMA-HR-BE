<?php

namespace App\Livewire;

use App\Models\JamKerja;
use App\Models\JamKerjaKaryawan;
use App\Models\Karyawan;
use Carbon\Carbon;
use Livewire\Component;
use RealRashid\SweetAlert\Facades\Alert;
use Livewire\WithPagination;

class InputJamKerja extends Component
{
    use WithPagination;

    public $perPage = 10;
    public $karyawan;
    public $listJamKerja;
    public $jamKerjaList;
    
    // Form properties
    public $shift_karyawan = '';
    public $dari_tanggal = '';
    public $sampai_tanggal = '';

    protected $paginationTheme = 'tailwind';

    protected $rules = [
        'shift_karyawan' => 'required|exists:jam_kerja,id',
        'dari_tanggal'   => 'required|date',
        'sampai_tanggal' => 'required|date|after_or_equal:dari_tanggal',
    ];

    protected $messages = [
        'shift_karyawan.required' => 'Pilihan jam kerja harus dipilih.',
        'shift_karyawan.exists' => 'Jam kerja yang dipilih tidak valid.',
        'dari_tanggal.required' => 'Tanggal mulai harus diisi.',
        'dari_tanggal.date' => 'Format tanggal mulai tidak valid.',
        'sampai_tanggal.required' => 'Tanggal selesai harus diisi.',
        'sampai_tanggal.date' => 'Format tanggal selesai tidak valid.',
        'sampai_tanggal.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
    ];

    public function mount($id)
    {
        $this->karyawan = Karyawan::findOrFail($id);
        $this->listJamKerja = JamKerja::all();
        $this->jamKerjaList = JamKerja::pluck('nama_jam_kerja', 'id');
    }

    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public function render()
    {
        // Ambil data jam kerja dengan pagination
        $jamKerjaData = $this->karyawan->jamKerjaKaryawan()
            ->paginate($this->perPage);

        // Map data untuk menambahkan nama_jam_kerja
        $jamKerjaData->getCollection()->transform(function ($item) {
            $item->nama_jam_kerja = $this->jamKerjaList[$item->jam_kerja_id] ?? 'Tidak Ada';
            return $item;
        });

        return view('livewire.input-jam-kerja', compact('jamKerjaData'));
    }

    public function inputJamKerja()
    {
        $this->validate();

        try {
            $shift = JamKerja::findOrFail($this->shift_karyawan);
            $adminId = 1; // Use authenticated user ID or default to 1

            $startDate = Carbon::parse($this->dari_tanggal);
            $toDate = Carbon::parse($this->sampai_tanggal);
            $totalHari = $startDate->diffInDays($toDate) + 1;

            // Check for existing records to avoid duplicates
            $existingDates = JamKerjaKaryawan::where('karyawan_id', $this->karyawan->id)
                ->whereBetween('tanggal', [$startDate->toDateString(), $toDate->toDateString()])
                ->pluck('tanggal')
                ->toArray();

            $data = [];
            for ($i = 0; $i < $totalHari; $i++) {
                $tanggal = $startDate->copy()->addDays($i)->toDateString();
                
                // Skip if date already exists
                if (in_array($tanggal, $existingDates)) {
                    continue;
                }

                $data[] = [
                    'karyawan_id'  => $this->karyawan->id,
                    'jam_kerja_id' => $shift->id,
                    'jam_masuk'    => $shift->jam_masuk,
                    'jam_pulang'   => $shift->jam_pulang,
                    'created_by'   => $adminId,
                    'tanggal'      => $tanggal,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ];
            }

            if (!empty($data)) {
                JamKerjaKaryawan::insert($data);
                Alert::success('Berhasil', 'Jam Kerja Berhasil Ditambahkan');
                $this->reset(['shift_karyawan', 'dari_tanggal', 'sampai_tanggal']);
            } else {
                Alert::warning('Peringatan', 'Tidak ada data baru yang ditambahkan. Semua tanggal sudah ada.');
            }

        } catch (\Exception $e) {
            Alert::error('Error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function deleteJamKerja($id)
    {
        try {
            $jamKerjaKaryawan = JamKerjaKaryawan::findOrFail($id);
            $jamKerjaKaryawan->delete();
            
            Alert::success('Berhasil', 'Jam Kerja Berhasil Dihapus');
        } catch (\Exception $e) {
            Alert::error('Error', 'Terjadi kesalahan saat menghapus data');
        }
    }
}