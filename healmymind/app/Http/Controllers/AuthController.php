<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\PsychologistProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            
            // Debug: Cek role user
            \Log::info('User logged in:', [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'is_active' => $user->is_active
            ]);
            
            // Redirect berdasarkan role
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            } elseif ($user->isPsychologist()) {
                // Cek jika psychologist sudah verified
                if ($user->isVerifiedPsychologist()) {
                    return redirect()->route('psychologist.dashboard');
                } else {
                    Auth::logout();
                    return back()->withErrors([
                        'email' => 'Akun psikolog Anda sedang menunggu verifikasi admin.',
                    ]);
                }
            } else {
                return redirect()->route('user.dashboard');
            }
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function registerForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'phone' => 'required|string|max:15',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female,other',
            'address' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
            'phone' => $request->phone,
            'date_of_birth' => $request->date_of_birth,
            'gender' => $request->gender,
            'address' => $request->address,
            'is_active' => true
        ]);

        Auth::login($user);

        return redirect()->route('user.dashboard')->with('success', 'Registrasi berhasil!');
    }

    public function showPsychologistRegister()
    {
        return view('auth.register-psychologist');
    }

    public function registerPsychologist(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'phone' => 'required|string|max:15',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female,other',
            'address' => 'required|string',
            'license_number' => 'required|string|unique:psychologist_profiles',
            'specialization' => 'required|string',
            'education' => 'required|string',
            'experience_years' => 'required|integer|min:0',
            'expertise' => 'required|array|min:1',
            'bio' => 'required|string|min:100',
            'hourly_rate' => 'required|numeric|min:0',
            'document' => 'required|file|mimes:pdf,jpg,png|max:5120'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Handle document upload
        $documentPath = $request->file('document')->store('psychologist_documents', 'public');

        // Create user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'psychologist',
            'phone' => $request->phone,
            'date_of_birth' => $request->date_of_birth,
            'gender' => $request->gender,
            'address' => $request->address,
            'is_active' => false // Nonaktif sampai diverifikasi
        ]);

        // Create psychologist profile
        PsychologistProfile::create([
            'user_id' => $user->id,
            'license_number' => $request->license_number,
            'specialization' => $request->specialization,
            'education' => $request->education,
            'experience_years' => $request->experience_years,
            'expertise' => $request->expertise,
            'bio' => $request->bio,
            'hourly_rate' => $request->hourly_rate,
            'document_path' => $documentPath,
            'is_verified' => false
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Profil Anda sedang menunggu verifikasi admin.');
    }

    public function dashboard()
    {
        $user = Auth::user();
        
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isPsychologist()) {
            return redirect()->route('psychologist.dashboard');
        } else {
            return redirect()->route('user.dashboard');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/')->with('success', 'Anda telah berhasil logout.');
    }
}