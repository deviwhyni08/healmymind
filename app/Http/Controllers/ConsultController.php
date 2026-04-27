<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ConsultController extends Controller
{
    /**
     * Display a listing of psychologists
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $psychologists = $this->getPsychologists();
        return view('consult.index', compact('psychologists'));
    }

    /**
     * Get all psychologists data
     *
     * @return array
     */
    private function getPsychologists()
    {
        return [
            [
                'id' => 1,
                'name' => 'Dr. Aisyah Rahma, M.Psi',
                'specialty' => 'Kecemasan & Stres',
                'image' => asset('images/psychologists/laila.jpg'),
                'rating' => 4.8,
                'experience' => '8 tahun',
                'sessions' => 1250
            ],
            [
                'id' => 2,
                'name' => 'Dr. Dimas Aryo, M.Psi',
                'specialty' => 'Hubungan & Keluarga',
                'image' => asset('images/psychologists/dimas.jpg'),
                'rating' => 4.9,
                'experience' => '10 tahun',
                'sessions' => 1580
            ],
            [
                'id' => 3,
                'name' => 'Dr. Nabila Putri, M.Psi',
                'specialty' => 'Kesehatan Mental Remaja',
                'image' => asset('images/psychologists/nabila.jpg'),
                'rating' => 4.8,
                'experience' => '7 tahun',
                'sessions' => 980
            ],
            [
                'id' => 4,
                'name' => 'Dr. Reza Maulana, M.Psi',
                'specialty' => 'Trauma & Pemulihan Diri',
                'image' => asset('images/psychologists/reza.jpg'),
                'rating' => 4.9,
                'experience' => '12 tahun',
                'sessions' => 2100
            ],
            [
                'id' => 5,
                'name' => 'Dr. Intan Safira, M.Psi',
                'specialty' => 'Kecemasan Sosial & Overthinking',
                'image' => asset('images/psychologists/intan.jpg'),
                'rating' => 4.8,
                'experience' => '6 tahun',
                'sessions' => 850
            ],
            [
                'id' => 6,
                'name' => 'Dr. Farhan Hidayat, M.Psi',
                'specialty' => 'Manajemen Emosi & Amarah',
                'image' => asset('images/psychologists/farhan.jpg'),
                'rating' => 4.9,
                'experience' => '9 tahun',
                'sessions' => 1350
            ],
            [
                'id' => 7,
                'name' => 'Dr. Laila Karimah, M.Psi',
                'specialty' => 'Psikologi Anak & Remaja',
                'image' => asset('images/psychologists/gadis.jpg'),
                'rating' => 4.8,
                'experience' => '11 tahun',
                'sessions' => 1680
            ],
            [
                'id' => 8,
                'name' => 'Dr. Rizky Aditya, M.Psi',
                'specialty' => 'Konseling Pernikahan',
                'image' => asset('images/psychologists/rizky.jpg'),
                'rating' => 4.9,
                'experience' => '13 tahun',
                'sessions' => 2250
            ],
            [
                'id' => 9,
                'name' => 'Dr. Maya Andini, M.Psi',
                'specialty' => 'Gangguan Tidur & Burnout',
                'image' => asset('images/psychologists/maya.jpg'),
                'rating' => 4.8,
                'experience' => '7 tahun',
                'sessions' => 920
            ],
            [
                'id' => 10,
                'name' => 'Dr. Fadhil Ramadhan, M.Psi',
                'specialty' => 'Motivasi Diri & Produktivitas',
                'image' => asset('images/psychologists/fadhil.jpg'),
                'rating' => 4.9,
                'experience' => '8 tahun',
                'sessions' => 1150
            ],
        ];
    }

    /**
     * Show booking form for specific psychologist
     *
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function terapi()
    {
        return view('consult.terapi');
    }
    public function book($id)
    {
        $psychologists = $this->getPsychologists();
        $psychologist = collect($psychologists)->firstWhere('id', $id);
        
        if (!$psychologist) {
            abort(404, 'Psikolog tidak ditemukan');
        }

        return view('consult.book', compact('psychologist'));
    }

    /**
     * Store booking
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'psychologist_id' => 'required|integer',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'date' => 'required|date|after:today',
            'time' => 'required',
            'message' => 'nullable|string|max:1000'
        ]);

        // TODO: Store booking in database
        // Booking::create($validated);

        return redirect()->route('consult.index')
            ->with('success', 'Janji konsultasi berhasil dibuat!');
    }

    /**
     * Filter psychologists by specialty
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function filter(Request $request)
    {
        $specialty = $request->input('specialty');
        $psychologists = $this->getPsychologists();

        if ($specialty && $specialty !== 'all') {
            $psychologists = array_filter($psychologists, function($psychologist) use ($specialty) {
                return stripos($psychologist['specialty'], $specialty) !== false;
            });
        }

        return response()->json([
            'success' => true,
            'data' => array_values($psychologists)
        ]);
    }
}