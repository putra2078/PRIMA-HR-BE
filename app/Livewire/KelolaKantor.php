<?php

namespace App\Livewire;

use App\Models\Office;
use Illuminate\Http\Request;
use Livewire\Component;
use RealRashid\SweetAlert\Facades\Alert;

class KelolaKantor extends Component
{
    public $showAdd = false;
    public $showdelete = false;
    public $isEdit = false;

    public $officeId; // simpan id kantor yg dipilih

    public $nama, $alamat, $lat, $long, $radius_absen;

    public $rules = [
            'nama' => 'required',
            'alamat' => 'required',
            'lat' => 'required',
            'long' => 'required',
            'radius_absen' => 'required'
        ],
        $messages = [
            'nama.required' => 'Nama Harus Diisi',
            'alamat.required' => 'Alamat Harus Diisi',
            'lat.required' => 'Lat Harus Diisi',
            'long.required' => 'Long Harus Diisi',
            'radius_absen.required' => 'Radius Absen Harus Diisi',
        ];

    // method buat set id
    public function setIdOffice($id, $isEdit = false)
    {
        $this->officeId = $id;
        $this->isEdit = $isEdit;

        if ($isEdit) {
            // ambil data untuk edit
            $office = Office::findOrFail($id);
            $this->nama = $office->nama;
            $this->alamat = $office->alamat;
            $this->lat = $office->lat;
            $this->long = $office->long;
            $this->radius_absen = $office->radius_absen;

            $this->showAdd = true; // buka modal edit
        } else {
            $this->showdelete = true; // buka modal delete
        }
    }

    public function update()
    {
        $validate = $this->validate($this->rules, $this->messages);
        try {
            $office = Office::findOrFail($this->officeId);
            $validate['nama_kantor'] = $this->nama;
            $validate['lat'] = $this->lat;
            $validate['long'] = $this->long;
            $validate['alamat'] = $this->alamat;
            $validate['radius_absen'] = $this->radius_absen;
            $office->update($validate);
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

    public function create()
    {
        $this->validate();

        Office::create([
            'nama'          => $this->nama,
            'alamat'        => $this->alamat,
            'lat'           => $this->lat,
            'long'          => $this->long,
            'radius_absen'  => $this->radius_absen,
        ]);

        // reset form
        $this->resetForm();

        // tutup modal
        $this->showAdd = false;

        // kasih notifikasi kalau mau
        Alert::success("Success", "Data Kantor Baru Berhasil Ditambahkan");
    }

    // method delete
    public function delete()
    {
        if ($this->officeId) {
            Office::findOrFail($this->officeId)->delete();
            session()->flash('message', 'Data kantor berhasil dihapus!');
        }

        $this->resetForm();
        $this->showdelete = false;
    }

    // reset form biar clean
    public function resetForm()
    {
        $this->officeId = null;
        $this->nama = $this->alamat = $this->lat = $this->long = $this->radius_absen = '';
        $this->isEdit = false;
    }

    public function render()
    {
        return view('livewire.kelola-kantor', [
            'office' => Office::paginate(10)
        ]);
    }
}
