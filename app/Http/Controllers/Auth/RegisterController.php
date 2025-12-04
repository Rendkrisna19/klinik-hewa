<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\RegistersUsers;

class RegisterController extends Controller
{
    use RegistersUsers {
        register as registration;
    }

    public function register(\Illuminate\Http\Request $request)
    {
        $this->validator($request->all())->validate();
        $this->create($request->all());

        // ✅ Setelah daftar, arahkan ke halaman login
        return redirect('/login')->with('success', 'Akun berhasil dibuat! Silakan login.');
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

protected function create(array $data)
{
    return User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => Hash::make($data['password']),
        'role_id' => 3, // ✅ Tambahkan ini → otomatis jadi pasien
    ]);
}
}
