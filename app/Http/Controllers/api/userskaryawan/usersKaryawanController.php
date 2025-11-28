<?php

namespace App\Http\Controllers\api\userskaryawan;

use App\Http\Controllers\Controller;
use App\Models\Users;
use Illuminate\Http\Request;

class usersKaryawanController extends Controller
{
    public function index(){
        return Users::all();
    }
}
