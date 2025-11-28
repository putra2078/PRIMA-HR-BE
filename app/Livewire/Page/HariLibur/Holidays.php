<?php

namespace App\Livewire\Page\HariLibur;

use App\Models\HariLibur;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;
use RealRashid\SweetAlert\Facades\Alert;

class Holidays extends Component
{   
     use WithPagination;
    public $search = '', $isEdit = false;
    public $showAdd = false, $showdelete = false;
    public $keterangan, $tanggal, $id_hari;
    protected $rules = [
        'keterangan' => 'required',
        'tanggal' => 'required',
    ];
    protected $message = [
        'keterangan.required' => 'Keterangan harus diisi',
        'tanggal.required' => 'Tanggal harus diisi',
    ];

    
    // create
    public function create(){
        $validate = $this->validate($this->rules, $this->message);
        try {
            $validate['created_by'] = Auth::user()->id;
            HariLibur::create($validate);
            $this->showAdd = false;
            $this->reset();
            $this->js("
                window.dispatchEvent(new CustomEvent('notyf', {
                    detail: { 
                        status: 'success', 
                        message: 'Data Berhasil Ditambahkan'
                    }
                }));
            ");
        } catch (\Throwable $th) {
            $this->js("
                window.dispatchEvent(new CustomEvent('notyf', {
                    detail: {
                        status: 'error', 
                        message: 'Data Gagal Ditambahkan'
                    }
            }));
            ");
        }
        
        
    }

    //update
    public function setEdit($id){
        $this->showAdd = true;
        $this->isEdit = true;
        $this->id_hari = $id;
        $jabatan = HariLibur::findOrFail($id);
        $this->keterangan = $jabatan->keterangan;
        $this->tanggal = $jabatan->tanggal;
    }
    public function edit(){
        try {
            //code...
            $data = HariLibur::findOrFail($this->id_hari);
            $validate = $this->validate($this->rules, $this->message);
            $validate['created_by'] = 1;
            $data->update($validate);
            $this->showAdd = false;
            $this->isEdit = false;
            $this->reset();
            $this->js("
                    window.dispatchEvent(new CustomEvent('notyf', {
                        detail: { 
                            status: 'success', 
                            message: 'Data Berhasil Diedit'
                        }
                    }));
            ");
        } catch (\Throwable $th) {
            $this->js("
                window.dispatchEvent(new CustomEvent('notyf', {
                    detail: {
                        status: 'error', 
                        message: 'Data Gagal Diedit'
                    }
            }));
            ");
        }
    }

    // delete

    public function setIdHari($id){
        $this->showdelete = true;
        $this->id_hari = $id;
    }
    public function delete(): void {
        try {
            $jabatan = HariLibur::findOrFail($this->id_hari);
            $jabatan->delete();
            $this->showdelete = false;
            $this->reset();
            $this->js("
                window.dispatchEvent(new CustomEvent('notyf', {
                    detail: { 
                        status: 'success', 
                        message: 'Data Berhasil Dihapus'
                    }
                }));
            ");
        } catch (\Throwable $th) {
            $this->js("
                window.dispatchEvent(new CustomEvent('notyf', {
                    detail: { 
                        status: 'error', 
                        message: 'Data Gagal Dihapus'
                    }
                }));
            ");
        }
        
    }
    


    public function render()
    {
        $query = HariLibur::query();

    if ($this->search) {
        $query->where('keterangan', 'like', '%' . $this->search . '%');
    }

    $data = $query->orderBy('tanggal', 'desc')->paginate(10)->through(function ($item) {
        $item->tanggal_format = Carbon::parse($item->tanggal)
            ->locale('id')
            ->translatedFormat('d M Y');
        
        $item->hari = Carbon::parse($item->tanggal)
            ->locale('id')
            ->translatedFormat('l');

        $item->isPast = Carbon::parse($item->tanggal)->isPast();

        return $item;
    });

    return view('livewire.page.hari-libur.holidays', [
        'dataholiday' => $data
    ]);
    }
}
