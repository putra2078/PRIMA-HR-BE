<?php

namespace App\Livewire\Page\KelolaDivisi;

use App\Models\Divisi;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Throwable;

class Index extends Component
{
    public $id_divisi, $nama_divisi, $slug, $status;
    public $showAdd = false, $isEdit = false, $showdelete = false;
    public $search = '';
    public $rules = [
        'nama_divisi' => 'required',
        'slug' => 'required',
        'status' => 'required',
    ],
    $messages = [
        'nama_divisi.required' => 'Nama Divisi Harus Diisi',
        'slug.required' => 'Slug Harus Diisi',
        'status.required' => 'Status Harus Diisi',
    ];

    public function create(){
        $validate = $this->validate($this->rules, $this->messages);
        try {
            $validate['nama_divisi'] = $this->nama_divisi;
            $validate['created_by'] = Auth::user()->id;
            $validate['slug'] = $this->slug;
            $validate['status'] = $this->status;
            Divisi::create($validate);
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
        } catch (Throwable $th) {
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

    public function setIdDivisi($id, $edit = false) {
        if (!$edit) {
            $this->showdelete = true;
            $this->id_divisi = $id;
        }
        else {
            $this->showAdd = true;
            $this->isEdit = true;
            $this->id_divisi = $id;
            $divisi = Divisi::findOrFail($id);
            $this->nama_divisi = $divisi->nama_divisi;
            $this->slug = $divisi->slug;
            $this->status = $divisi->status;
        }
    }

    public function update(){
        $validate = $this->validate($this->rules, $this->messages);
        try {
            $divisi = Divisi::findOrFail($this->id_divisi);
            $validate['nama_divisi'] = $this->nama_divisi;
            $validate['slug'] = $this->slug;
            $validate['status'] = $this->status;
            $divisi->update($validate);
            $this->showAdd = false;
            $this->isEdit = false;
            $this->reset();
            $this->js("
                    window.dispatchEvent(new CustomEvent('notyf', {
                        detail: { 
                            status: 'success', 
                            message: 'Data Berhasil Diubah'
                        }
                    }));
                ");
        } catch (\Throwable $th) {
            $this->js("
                    window.dispatchEvent(new CustomEvent('notyf', {
                        detail: { 
                            status: 'error', 
                            message: 'Data Gagal Diubah'
                        }
                    }));
                ");
        }
    }
    public function delete(){
        try {
            $divisi = Divisi::findOrFail($this->id_divisi);
            $divisi->delete();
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
            $rawMessage = $th->getMessage();

            if (str_contains($rawMessage, 'a foreign key constraint fails')) {
                $message = 'Data tidak bisa dihapus karena masih digunakan di tabel lain.';
            } else {
                $message = 'Data Gagal Dihapus: ' . $rawMessage;
            }
            $this->js("
                    window.dispatchEvent(new CustomEvent('notyf', {
                        detail: { 
                            status: 'error', 
                            message: '$message'
                        }
                    }));
                ");
        }
    
    }

    public function resetForm(){
        $this->reset();
    }

    
    public function render()
    {
        
        return view('livewire.page.kelola-divisi.index',[
            'dataDivisi' => Divisi::paginate(5)
        ]);
    }
}
