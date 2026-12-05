<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Customer; // Tambahkan ini jika sudah buat modelnya
use App\Models\Designer; // Tambahkan ini jika sudah buat modelnya
use App\Models\Seller;   // Tambahkan ini jika sudah buat modelnya
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Menampilkan halaman registrasi sesuai role di session.
     */
    public function create(): View
    {
        $role = session('selected_role', 'customer');

        // Arahkan ke view yang benar berdasarkan role
        if ($role === 'designer') {
            // Pastikan menggunakan view di folder designer/register
            return view('designer.register.index');
        }
        
        return view('register-customer');
    }

    /**
     * Menangani proses simpan data registrasi.
     */
    public function store(Request $request): RedirectResponse
    {
        $role = session('selected_role', 'customer');

        $rules = [
            'username' => ['required', 'string', 'max:100', 'unique:users'],
            'name'     => ['required', 'string', 'max:150'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:100', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ];

        // Add role-specific validation (semua field wajib diisi tanpa terkecuali)
        if ($role === 'seller') {
            $rules['store_name'] = ['required', 'string', 'max:150'];
            $rules['phone'] = ['required', 'string', 'max:20'];
            $rules['bank_name'] = ['required', 'string', 'max:50'];
            $rules['account_number'] = ['required', 'string', 'max:50'];
            $rules['store_address'] = ['required', 'string', 'max:500'];
        } elseif ($role === 'designer') {
            $rules['phone_number'] = ['required', 'string', 'max:20'];
            $rules['experience_years'] = ['required', 'integer', 'min:0'];
            $rules['specialty'] = ['required', 'string', 'max:100'];
            $rules['address'] = ['required', 'string', 'max:500'];
            $rules['bio'] = ['required', 'string', 'max:1000'];
        }

        $messages = [
            'required' => 'Kolom :attribute wajib diisi dan tidak boleh kosong.',
            'email.email' => 'Format email tidak valid. Pastikan menggunakan format yang benar (contoh: nama@domain.com).',
            'email.unique' => 'Email tersebut sudah terdaftar. Gunakan email lain.',
            'username.unique' => 'Username tersebut sudah digunakan. Pilih username lain.',
            'password.confirmed' => 'Konfirmasi password tidak cocok dengan password.',
        ];

        $request->validate($rules, $messages);

        // 1. Simpan ke tabel USERS
        $user = User::create([
            'username'  => $request->username,
            'full_name' => $request->name, 
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'role'      => session('selected_role', 'customer'), // Menyimpan 'customer', 'seller', atau 'designer'
        ]);

        // 2. OTOMATIS buatkan profil di tabel terkait
        if ($user->role === 'customer') {
            Customer::create(['user_id' => $user->id]);
        } elseif ($user->role === 'designer') {
            Designer::create([
                'user_id'          => $user->id,
                'studio_name'      => $request->username,
                'specialty'        => $request->specialty,
                'bio'              => $request->bio,
                'experience_years' => $request->experience_years ?? 0,
                'instagram_url'    => $request->portfolio_link,
            ]);
        } elseif ($user->role === 'seller') {
            Seller::create([
                'user_id'        => $user->id,
                'store_name'     => $request->store_name,
                'phone_number'   => $request->phone,
                'bank_name'      => $request->bank_name,
                // Kita hapus spasi yang dibuat oleh script auto-format JS temanmu
                'account_number' => str_replace(' ', '', $request->account_number), 
                'store_address'  => $request->store_address,
            ]);
        }

        event(new Registered($user));

        Auth::login($user);

        // Redirect ke dashboard sesuai role
        if ($user->role === 'seller') {
            return redirect()->route('seller.dashboard')->with('status', 'Registration successful! Your account is pending approval.');
        } elseif ($user->role === 'designer') {
            return redirect()->route('designer.dashboard')->with('status', 'Registration successful! Your account is pending approval.');
        }

        return redirect()->route('customer.homepage')->with('status', 'Registration successful!');
    }
}