<?php

namespace App\Livewire\Page\KelolaJabatan;

use App\Models\Divisi;
use App\Models\Jabatan;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;
use RealRashid\SweetAlert\Facades\Alert;


class Jobs extends Component
{
    use WithPagination;
    

    public $index = 1, $status, $id_jabatan, $jabatan, $divisi;

    public $showAdd = false, $showdelete = false;
    public $isEdit = false;
    public $search = '';
    protected $rules = [
        'jabatan' => 'required',
        'status' => 'required',
        'divisi' => 'required'
    ];
    protected $messages = [
        'jabatan.required' => 'Jabatan harus diisi',
        'status.required' => 'Status harus diisi',
        'divisi.required' => 'Divisi harus diisi'
    ];

    public function create() {
        $validate = $this->validate($this->rules, $this->messages);
        $validate['created_by'] = Auth::user()->id;
        $validate['nama_jabatan'] = $this->jabatan;
        $validate['status'] = $this->status;
        $validate['divisi_id'] = $this->divisi;


        Jabatan::create($validate);
        $this->showAdd = false;
        $this->js("
                    window.dispatchEvent(new CustomEvent('notyf', {
                        detail: { 
                            status: 'success', 
                            message: 'Data Berhasil Ditambahkan'
                        }
                    }));
                ");
        
    }   
    
    // delete

    public function  setIdJabatan($id) {
        $this->showdelete = true;
        $this->id_jabatan = $id;
    }
    public function delete($id) {
        $jabatan = Jabatan::findOrFail($id);
        $jabatan->delete();
        $this->showdelete = false;
        $this->js("
                    window.dispatchEvent(new CustomEvent('notyf', {
                        detail: { 
                            status: 'success', 
                            message: 'Data Berhasil Ditambahkan'
                        }
                    }));
                ");
    }

    // update

    public function setupdate($id) {
        $this->id_jabatan = $id;
        $jabatan = Jabatan::findOrFail($id);
        $this->jabatan = $jabatan->nama_jabatan;
        $this->status = $jabatan->status;
        $this->divisi = $jabatan->divisi_id;
        $this->showAdd = true;
        $this->isEdit = true;
    }

    public function update() {
        $jabatan = Jabatan::findOrFail($this->id_jabatan);
        $validate = $this->validate($this->rules, $this->messages);
        $validate['nama_jabatan'] = $this->jabatan;
        $validate['status'] = $this->status;
        $validate['divisi_id'] = $this->divisi;
        $jabatan->update($validate);
        $this->showAdd = false;
        $this->isEdit = false;
        $this->js("
                    window.dispatchEvent(new CustomEvent('notyf', {
                        detail: { 
                            status: 'success', 
                            message: 'Data Berhasil Diubah'
                        }
                    }));
                ");
    }
    
    
    // reset form
    public function resetform() {
        $this->isEdit = false;
        $this->id_jabatan = '';
        $this->jabatan = '';
        $this->status = '';
        
    }

    function mount() {
        
    }
    public function render()
    {
        if($this->search) {
            return view('livewire.page.kelola-jabatan.jobs', [
                'dataDivisi' => Divisi::all(),
                'dataJabatan' => Jabatan::where('nama_jabatan', 'like', '%'.$this->search.'%')->cursorPaginate(4)
            ]);
        }
        return view('livewire.page.kelola-jabatan.jobs', [
            'dataDivisi' => Divisi::all(),
            'dataJabatan' => Jabatan::cursorPaginate(4)
        ]);
    }
}