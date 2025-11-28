<?php

namespace App\Livewire;

use App\Models\Jabatan;
use App\Models\Karyawan;
use App\Models\Users;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use RealRashid\SweetAlert\Facades\Alert;

class AllEmployee extends Component
{
    public $showModal = false;
    public $departments = [];
    public $search = '';
    public $perPage;
    public $selectedDepartments = [];
    public $type = null;
    public $showDeleteModal = false;
    public $deleteId;
    
    public function render()
    {
        $allKaryawan = $this->getAllKaryawanProperty();
        return view('livewire.all-employee', compact('allKaryawan'));
    }

    public function mount()
{
    $this->perPage = $this->perPage ?? 10; // default 10
    $this->departments = Cache::remember('departments_list', 3600, function () {
        return Jabatan::pluck('nama_jabatan')->toArray();
    });
}

    public function applyFilter()
    {
        $this->showModal = false;
        $this->dispatch('filterApplied', [
            'selectedDepartments' => $this->selectedDepartments,
            'type' => $this->type,
        ]);
    }

    public function getAllKaryawanProperty()
    {
        // Kalau ada filter / search, jangan cache, biar real-time
        if ($this->search || $this->selectedDepartments || $this->type) {
            $query = Karyawan::with('jabatan')->orderBy('created_at', 'desc');
            $query = $this->filterByDepartments($query);
            $query = $this->filterByType($query);
            $query = $this->filterBySearch($query);
            return $query->paginate($this->perPage);
        }

        // Cache data default (tanpa filter) 5 menit
        return Karyawan::with('jabatan')->orderBy('created_at', 'desc')->paginate($this->perPage);
    }

    protected function filterByDepartments($query)
    {
        return $query->when(!empty($this->selectedDepartments), function ($q) {
            $q->whereHas('jabatan', function ($q2) {
                $q2->whereIn('nama_jabatan', $this->selectedDepartments);
            });
        });
    }

    protected function filterByType($query)
    {
        return $query->when(!empty($this->type), function ($q) {
            $q->where('type', $this->type);
        });
    }

    protected function filterBySearch($query)
    {
        return $query->when($this->search, function ($q, $search) {
            $q->where('nama_karyawan', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhereHas('jabatan', fn($q2) => $q2->where('nama_jabatan', 'like', "%{$search}%"))
                ->orWhere('nip', 'like', "%{$search}%");
        });
    }

public function delete()
{
    try {
        $karyawan = Karyawan::findOrFail($this->deleteId);

        // Cari user terkait
        $user = $karyawan->user; // asumsi relasi di model Karyawan: user()

        // Hapus karyawan dulu
        $karyawan->delete();

        // Kalau ada user terkait, hapus juga
        if ($user) {
            $user->delete();
        }

        $this->showDeleteModal = false;

        Alert::success('Berhasil', 'Data karyawan (beserta user) berhasil dihapus');
        return redirect()->back();
    } catch (\Exception $e) {
        Log::error('Gagal hapus karyawan: '.$e->getMessage());
        Alert::error('Gagal', 'Terjadi kesalahan saat menghapus data karyawan.');
    }
}

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->showDeleteModal = true;
    }

    public function cancel()
    {
        $this->reset(['selectedDepartments', 'type', 'showModal']);
    }

    // API with Cache
    public function allEmployeeApi()
    {
        try {
            // Cache API result 5 menit
            $allKaryawan = Cache::remember('all_karyawan_api', 300, function () {
                return Karyawan::with('jabatan')->orderBy('created_at', 'desc')->get();
            });

            return response()->json([
                'status' => true,
                'message' => 'Data karyawan berhasil diambil.',
                'data' => $allKaryawan
            ], 200);
        } catch (\Exception $error) {
            Log::error('Gagal mengambil data karyawan: ' . $error->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan saat mengambil data karyawan.',
                'error' => $error->getMessage(),
            ], 500);
        }
    }

    public function getAllUsers()
    {
        // Cache user list 5 menit
        $users = Cache::remember('users_list', 300, function () {
            return Users::all();
        });

        return response()->json([
            'status' => true,
            'message' => 'Data users berhasil diambil.',
            'data' => $users
        ], 200);
    }
}
