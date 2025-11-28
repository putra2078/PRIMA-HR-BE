<?php

namespace App\Http\Controllers\api\auth;

use App\Http\Controllers\Controller;
use App\Models\Users;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Throwable;

use function Laravel\Prompts\password;

class authController extends Controller
{
    public function login(Request $request){
        $rules = [
            'username' => 'required',
            'password' => 'required',
        ];
        $request->validate($rules);
        $username = $request->input('username');
        $password = $request->input('password');
        $users = Users::with('karyawan')->where('username', $username)->first();
        $passwordHash = $users->password??null;
        
        if (!$users){
            return response()->json([
                'message' => 'Username Tidak Ditemukan',
                'status_code' => 404
            ], 404);
        }
        // jika pw salah
        if(!Hash::check($password, $passwordHash)){
            return response()->json([
                'message' => 'Password Salah',
                'status_code' => 401
            ], 401);
        }
        // jika berhasil
        $token = $users->createToken('auth_token')->plainTextToken;
        return response()->json([
            'message' => 'Login Berhasil',
            'status_code' => 200,
            'token' => $token,
            'data' => $users
        ], 200);
    }
    
    public function logout(Request $request){
    if (!$request->user()) {
        return response()->json([
            'message' => 'Unauthorized',
            'status_code' => 401
        ], 401);
    }

    $request->user()->currentAccessToken()->delete();
    return response()->json([
        'message' => 'Logout Berhasil',
        'status_code' => 200
    ], 200);
}
    public function register(Request $request){
        $rules = [
            'name' => 'required',
            'username' => 'required',
            'password' => 'required',
        ];
        try {
            $validate = $request->validate($rules);
            $validate['password'] = Hash::make($validate['password']);
            $users = Users::create($validate);
            return response()->json([
                'message' => 'Register Berhasil',
                'status_code' => 200,
                'data' => $users
            ], 200);
        } catch (Throwable $th) {
            return response()->json([
                'message' => 'Register Gagal',
                'status_code' => 500,
                'data' => $th->getMessage()
            ], 500);
        }
    }
    
    public function delete($id){
        try {
            $users = Users::findOrFail($id);
            $users->delete();
            return response()->json([
                'message' => 'Delete Berhasil',
                'status_code' => 200,
                'data' => $users
            ], 200);
        } catch (Throwable $th) {
            return response()->json([
                'message' => 'Delete Gagal',
                'status_code' => 500,
                'data' => $th->getMessage()
            ], 500);
        }
    }

    public function changePassword(Request $request){
        try {
            $userId = auth()->user()->id;
            $users = Users::findOrFail($userId);
            $dbPassword = $users->password??null;
            $password = $request->input('password');
            $newPassword = $request->input('new_password');
            //jika pw salah
            if (!Hash::check($password, $dbPassword)){
                return response()->json([
                    'message' => 'Password Salah',
                    'status_code' => 401
                ], 401);
            } 
            //else
            $users->update([
                'password' => Hash::make($newPassword)
            ]);
            return response()->json([
                'message' => 'Ubah Password Berhasil',
                'status_code' => 200,
                'data' => $users
            ], 200);
            
        } catch (Throwable $th) {
            return response()->json([
                'message' => 'Ubah Password Gagal',
                'status_code' => 500,
                'data' => $th->getMessage()
            ], 500);
        }
    }


}
