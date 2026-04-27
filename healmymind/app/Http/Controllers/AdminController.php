<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\PsychologistProfile;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Statistics
        $stats = [
            'total_users' => User::where('role', 'user')->count(),
            'total_psychologists' => User::where('role', 'psychologist')->count(),
            'pending_psychologists' => PsychologistProfile::pending()->count(),
            'total_appointments' => Appointment::count(),
            'today_appointments' => Appointment::whereDate('appointment_date', today())->count(),
            'revenue' => Appointment::where('status', 'completed')->sum('price')
        ];

        // Recent appointments
        $recentAppointments = Appointment::with(['user', 'psychologist.user'])
            ->latest()
            ->take(5)
            ->get();

        // Recent pending psychologists
        $recentPendingPsychologists = PsychologistProfile::with('user')
            ->pending()
            ->latest()
            ->take(5)
            ->get();

        // Monthly appointments chart data
        $monthlyAppointments = Appointment::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as count')
            )
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('count', 'month')
            ->toArray();

        return view('admin.dashboard', compact(
            'stats', 
            'recentAppointments', 
            'recentPendingPsychologists',
            'monthlyAppointments'
        ));
    }

    public function users()
    {
        $users = User::where('role', 'user')
            ->withCount(['appointments'])
            ->latest()
            ->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function psychologists()
    {
        $psychologists = User::where('role', 'psychologist')
            ->with(['psychologistProfile'])
            ->withCount(['appointments as completed_sessions' => function($query) {
                $query->where('status', 'completed');
            }])
            ->latest()
            ->paginate(10);

        return view('admin.psychologists.index', compact('psychologists'));
    }

    public function pendingPsychologists()
    {
        $pendingPsychologists = PsychologistProfile::with('user')
            ->pending()
            ->latest()
            ->paginate(10);

        return view('admin.psychologists.pending', compact('pendingPsychologists'));
    }

    public function verifyPsychologist(Request $request, $id)
    {
        $profile = PsychologistProfile::with('user')->findOrFail($id);
        
        $profile->update([
            'is_verified' => true,
            'verified_at' => now(),
            'verified_by' => auth()->id()
        ]);

        // Aktifkan user
        $profile->user->update(['is_active' => true]);

        return redirect()->route('admin.psychologists.pending')
            ->with('success', 'Psikolog ' . $profile->user->name . ' berhasil diverifikasi.');
    }

    public function rejectPsychologist(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|min:10|max:500'
        ]);

        $profile = PsychologistProfile::with('user')->findOrFail($id);
        
        $profile->update([
            'rejection_reason' => $request->rejection_reason
        ]);

        return redirect()->route('admin.psychologists.pending')
            ->with('success', 'Psikolog ' . $profile->user->name . ' berhasil ditolak.');
    }

    public function appointments()
    {
        $appointments = Appointment::with(['user', 'psychologist.user'])
            ->latest()
            ->paginate(10);

        return view('admin.appointments.index', compact('appointments'));
    }

    public function reports()
    {
        // Monthly revenue report
        $monthlyRevenue = Appointment::where('status', 'completed')
            ->select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(price) as revenue')
            )
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Psychologist performance
        $psychologistPerformance = User::where('role', 'psychologist')
            ->withCount(['appointments as total_sessions' => function($query) {
                $query->where('status', 'completed');
            }])
            ->withSum(['appointments as total_revenue' => function($query) {
                $query->where('status', 'completed');
            }], 'price')
            ->having('total_sessions', '>', 0)
            ->orderBy('total_revenue', 'desc')
            ->get();

        return view('admin.reports.index', compact('monthlyRevenue', 'psychologistPerformance'));
    }

    public function settings()
    {
        return view('admin.settings');
    }
}