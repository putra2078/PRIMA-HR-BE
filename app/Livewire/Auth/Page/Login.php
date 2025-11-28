<?php

namespace App\Livewire\Auth\Page;

use App\Models\Admin;
use App\Models\Users;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Component;
use RealRashid\SweetAlert\Facades\Alert;

use function Laravel\Prompts\warning;

class Login extends Component
{
    #[Layout('components.layouts.auth')]
    public $username, $password;
    protected $rules = [
        'username' => 'required',
        'password' => 'required',
    ];
    protected $messages = [
        'username.required' => 'Username harus diisi',
        'password.required' => 'Password harus diisi',
    ];

    public function login()
    {
        
        $validate = $this->validate($this->rules, $this->messages);
        $users = Admin::where('username', '=', $validate['username'])->first();
        if ($users) {
            // jika pw salah
            if(!Hash::check($validate['password'], $users->password??null)){
                $this->js("
                    window.dispatchEvent(new CustomEvent('notyf', {
                        detail: { 
                            status: 'error', 
                            message: 'Password Salah'
                        }
                    }));
                ");
            }else{
                // jika pw benar
                Auth::login($users);
                session()->regenerate();
                Alert::success('Success', 'Login Berhasil');
                return redirect()->route('dashboard');
            }
        }
        // jika username tida ada
        else {
        
        $this->js("
            window.dispatchEvent(new CustomEvent('notyf', {
                detail: { 
                    status: 'error', 
                    message: 'Username Tidak Ditemukan'
                }
            }));
        ");
        }
    }
    public function render()
    {
        return view('livewire.auth.page.login');
    }
}
