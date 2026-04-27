@extends('layouts.app')

@section('title', 'Kelas Mindfulness - Heal My Mind')

@section('content')
<div class="min-h-screen bg-white">
    <!-- Hero Section with Enhanced Design -->
    <section class="relative overflow-hidden bg-gradient-to-br from-indigo-50 via-blue-50 to-purple-50 py-24 md:py-32">
        <div class="absolute inset-0 bg-grid-pattern opacity-5"></div>
        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-5xl mx-auto text-center">
                <div class="inline-block mb-6 px-4 py-2 bg-blue-100 text-blue-700 rounded-full text-sm font-medium">
                    ✨ Program Terverifikasi oleh Psikolog Klinis
                </div>
                <h1 class="text-4xl md:text-6xl font-bold mb-6 text-gray-900 leading-tight">
                    Temukan Kedamaian<br/>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-purple-600">
                        Melalui Mindfulness
                    </span>
                </h1>
                <p class="text-xl md:text-2xl mb-10 text-gray-600 max-w-3xl mx-auto leading-relaxed">
                    Program mindfulness berbasis sains yang dipandu langsung oleh psikolog profesional untuk kesehatan mental yang optimal
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                    <a href="#daftar" class="inline-flex items-center justify-center bg-gradient-to-r from-blue-600 to-purple-600 text-white px-8 py-4 rounded-xl font-semibold hover:shadow-2xl hover:scale-105 transition-all duration-300 shadow-lg">
                        Mulai Perjalanan Anda
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </a>
                    <a href="#program" class="inline-flex items-center justify-center border-2 border-gray-300 text-gray-700 px-8 py-4 rounded-xl font-semibold hover:border-blue-600 hover:text-blue-600 transition-all duration-300">
                        Lihat Program
                    </a>
                </div>
                
                <!-- Stats -->
                <div class="mt-16 grid grid-cols-3 gap-8 max-w-3xl mx-auto">
                    <div class="text-center">
                        <div class="text-3xl md:text-4xl font-bold text-blue-600 mb-2">500+</div>
                        <div class="text-sm text-gray-600">Peserta Puas</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl md:text-4xl font-bold text-purple-600 mb-2">95%</div>
                        <div class="text-sm text-gray-600">Tingkat Kepuasan</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl md:text-4xl font-bold text-green-600 mb-2">15+</div>
                        <div class="text-sm text-gray-600">Psikolog Expert</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- What is Mindfulness - Enhanced -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <div class="grid md:grid-cols-2 gap-12 items-center">
                    <div>
                        <div class="inline-block mb-4 px-4 py-2 bg-blue-50 text-blue-600 rounded-full text-sm font-medium">
                            Tentang Mindfulness
                        </div>
                        <h2 class="text-4xl font-bold text-gray-900 mb-6">Apa itu Mindfulness?</h2>
                        <p class="text-lg text-gray-600 mb-6 leading-relaxed">
                            Mindfulness adalah praktik kesadaran penuh untuk hidup di momen sekarang tanpa menghakimi. 
                            Teknik yang telah terbukti secara ilmiah ini membantu Anda:
                        </p>
                        <ul class="space-y-4">
                            <li class="flex items-start">
                                <svg class="w-6 h-6 text-green-500 mr-3 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="text-gray-700">Mengurangi stres dan kecemasan secara signifikan</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-6 h-6 text-green-500 mr-3 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="text-gray-700">Meningkatkan fokus dan produktivitas harian</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-6 h-6 text-green-500 mr-3 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="text-gray-700">Memperbaiki kualitas tidur dan kesehatan mental</span>
                            </li>
                        </ul>
                    </div>
                    <div class="relative">
                        <div class="aspect-square bg-gradient-to-br from-blue-100 to-purple-100 rounded-3xl p-8 flex items-center justify-center">
                            <div class="text-center">
                                <div class="text-8xl mb-4">🧘‍♀️</div>
                                <p class="text-gray-700 font-medium">Didukung oleh penelitian ilmiah dari Harvard Medical School & Stanford University</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits - Enhanced Grid -->
    <section class="py-20 bg-gradient-to-b from-gray-50 to-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Manfaat yang Akan Anda Rasakan</h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Program mindfulness kami dirancang untuk memberikan hasil nyata dan berkelanjutan
                </p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-7xl mx-auto">
                <!-- Benefit Card 1 -->
                <div class="group bg-white p-8 rounded-2xl shadow-sm hover:shadow-2xl transition-all duration-300 border border-gray-100">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-900">Mengurangi Stres</h3>
                    <p class="text-gray-600 leading-relaxed">Teknik pernapasan dan meditasi terbukti menurunkan kortisol hingga 30% dalam 8 minggu</p>
                </div>

                <!-- Benefit Card 2 -->
                <div class="group bg-white p-8 rounded-2xl shadow-sm hover:shadow-2xl transition-all duration-300 border border-gray-100">
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-900">Meningkatkan Fokus</h3>
                    <p class="text-gray-600 leading-relaxed">Tingkatkan konsentrasi dan produktivitas dengan latihan awareness yang terstruktur</p>
                </div>

                <!-- Benefit Card 3 -->
                <div class="group bg-white p-8 rounded-2xl shadow-sm hover:shadow-2xl transition-all duration-300 border border-gray-100">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-900">Kesehatan Emosional</h3>
                    <p class="text-gray-600 leading-relaxed">Kelola emosi dengan lebih baik dan tingkatkan kebahagiaan serta kesejahteraan mental</p>
                </div>

                <!-- Benefit Card 4 -->
                <div class="group bg-white p-8 rounded-2xl shadow-sm hover:shadow-2xl transition-all duration-300 border border-gray-100">
                    <div class="w-16 h-16 bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-900">Kualitas Tidur Lebih Baik</h3>
                    <p class="text-gray-600 leading-relaxed">Atasi insomnia dan tingkatkan kualitas tidur dengan teknik relaksasi yang efektif</p>
                </div>

                <!-- Benefit Card 5 -->
                <div class="group bg-white p-8 rounded-2xl shadow-sm hover:shadow-2xl transition-all duration-300 border border-gray-100">
                    <div class="w-16 h-16 bg-gradient-to-br from-red-500 to-red-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-900">Hubungan yang Lebih Baik</h3>
                    <p class="text-gray-600 leading-relaxed">Tingkatkan empati dan komunikasi untuk hubungan personal yang lebih harmonis</p>
                </div>

                <!-- Benefit Card 6 -->
                <div class="group bg-white p-8 rounded-2xl shadow-sm hover:shadow-2xl transition-all duration-300 border border-gray-100">
                    <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-900">Energi & Vitalitas</h3>
                    <p class="text-gray-600 leading-relaxed">Rasakan peningkatan energi dan semangat hidup yang lebih positif setiap hari</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Programs Section - Enhanced Cards -->
    <section id="program" class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Program Mindfulness Kami</h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Pilih program yang sesuai dengan kebutuhan dan tujuan kesehatan mental Anda
                </p>
            </div>
            
            <div class="max-w-6xl mx-auto grid md:grid-cols-3 gap-8">
                @php
                $programs = [
                    [
                        'name' => 'Mindfulness untuk Pemula',
                        'badge' => 'Paling Populer',
                        'badge_color' => 'bg-blue-500',
                        'duration' => '4 Minggu',
                        'sessions' => '8 Sesi',
                        'frequency' => '2x seminggu',
                        'price' => 'Rp 1.500.000',
                        'description' => 'Program pengenalan mindfulness yang sempurna untuk pemula. Pelajari teknik dasar meditasi dan kesadaran penuh.',
                        'features' => [
                            'Pengenalan mindfulness',
                            'Teknik pernapasan dasar',
                            'Meditasi guided',
                            'Materi digital lengkap',
                            'Grup support WhatsApp'
                        ],
                        'color' => 'blue'
                    ],
                    [
                        'name' => 'Mindfulness untuk Kecemasan',
                        'badge' => 'Best Value',
                        'badge_color' => 'bg-purple-500',
                        'duration' => '6 Minggu',
                        'sessions' => '12 Sesi',
                        'frequency' => '2x seminggu',
                        'price' => 'Rp 2.200.000',
                        'description' => 'Program khusus untuk mengatasi kecemasan dan overthinking dengan teknik mindfulness yang terbukti efektif.',
                        'features' => [
                            'Semua dari program pemula',
                            'Teknik anti-anxiety',
                            'Managing overthinking',
                            'Konsultasi 1-on-1',
                            'Workbook eksklusif'
                        ],
                        'color' => 'purple'
                    ],
                    [
                        'name' => 'Mindfulness & Self-Compassion',
                        'badge' => 'Most Comprehensive',
                        'badge_color' => 'bg-green-500',
                        'duration' => '8 Minggu',
                        'sessions' => '16 Sesi',
                        'frequency' => '2x seminggu',
                        'price' => 'Rp 2.800.000',
                        'description' => 'Program lengkap untuk mengembangkan kasih sayang pada diri sendiri dan meningkatkan self-esteem secara holistik.',
                        'features' => [
                            'Semua dari program sebelumnya',
                            'Self-compassion practices',
                            'Healing inner critic',
                            '2x konsultasi 1-on-1',
                            'Sertifikat penyelesaian'
                        ],
                        'color' => 'green'
                    ]
                ];
                @endphp

                @foreach($programs as $index => $program)
                <div class="relative bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 border-2 border-gray-100 overflow-hidden {{ $index === 1 ? 'md:scale-105' : '' }}">
                    <!-- Badge -->
                    <div class="absolute top-6 right-6">
                        <span class="{{ $program['badge_color'] }} text-white text-xs font-bold px-3 py-1 rounded-full">
                            {{ $program['badge'] }}
                        </span>
                    </div>
                    
                    <div class="p-8">
                        <!-- Program Icon -->
                        <div class="w-14 h-14 bg-{{ $program['color'] }}-100 rounded-xl flex items-center justify-center mb-6">
                            <svg class="w-8 h-8 text-{{ $program['color'] }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                            </svg>
                        </div>
                        
                        <!-- Program Name -->
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">{{ $program['name'] }}</h3>
                        
                        <!-- Description -->
                        <p class="text-gray-600 mb-6 leading-relaxed">{{ $program['description'] }}</p>
                        
                        <!-- Duration & Sessions -->
                        <div class="flex items-center gap-4 mb-6 text-sm text-gray-500">
                            <span class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                {{ $program['duration'] }}
                            </span>
                            <span class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                {{ $program['sessions'] }}
                            </span>
                        </div>
                        
                        <!-- Features List -->
                        <ul class="space-y-3 mb-8">
                            @foreach($program['features'] as $feature)
                            <li class="flex items-start text-sm text-gray-700">
                                <svg class="w-5 h-5 text-green-500 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                {{ $feature }}
                            </li>
                            @endforeach
                        </ul>
                        
                        <!-- Price -->
                        <div class="border-t border-gray-200 pt-6">
                            <div class="text-3xl font-bold text-gray-900 mb-4">{{ $program['price'] }}</div>
                            <a href="#daftar" class="block w-full text-center bg-gradient-to-r from-{{ $program['color'] }}-600 to-{{ $program['color'] }}-700 text-white py-3 rounded-xl font-semibold hover:shadow-lg transition-all duration-300">
                                Pilih Program
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Money Back Guarantee -->
            <div class="mt-12 text-center">
                <div class="inline-flex items-center bg-green-50 text-green-700 px-6 py-3 rounded-full">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                    <span class="font-medium">Garansi uang kembali 100% dalam 7 hari pertama</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Schedule Section -->
    <section class="py-20 bg-gradient-to-b from-gray-50 to-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Jadwal Kelas Fleksibel</h2>
                <p class="text-xl text-gray-600">Pilih waktu yang paling sesuai dengan rutinitas Anda</p>
            </div>
            
            <div class="max-w-4xl mx-auto">
                <div class="grid md:grid-cols-2 gap-6">
                    <!-- Weekday Morning -->
                    <div class="bg-white rounded-2xl p-6 shadow-md hover:shadow-xl transition-all duration-300 border border-gray-100">
                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mr-4 flex-shrink-0">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-lg text-gray-900 mb-2">Senin & Rabu (Pagi)</h4>
                                <p class="text-gray-600 mb-1">07:00 - 08:30 WIB</p>
                                <span class="inline-block bg-blue-50 text-blue-700 text-xs font-medium px-3 py-1 rounded-full mt-2">
                                    Cocok untuk profesional
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Weekday Evening -->
                    <div class="bg-white rounded-2xl p-6 shadow-md hover:shadow-xl transition-all duration-300 border border-gray-100">
                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mr-4 flex-shrink-0">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-lg text-gray-900 mb-2">Senin & Rabu (Sore)</h4>
                                <p class="text-gray-600 mb-1">18:00 - 19:30 WIB</p>
                                <span class="inline-block bg-purple-50 text-purple-700 text-xs font-medium px-3 py-1 rounded-full mt-2">
                                    Setelah kerja
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Tuesday Thursday Morning -->
                    <div class="bg-white rounded-2xl p-6 shadow-md hover:shadow-xl transition-all duration-300 border border-gray-100">
                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mr-4 flex-shrink-0">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-lg text-gray-900 mb-2">Selasa & Kamis (Pagi)</h4>
                                <p class="text-gray-600 mb-1">09:00 - 10:30 WIB</p>
                                <span class="inline-block bg-green-50 text-green-700 text-xs font-medium px-3 py-1 rounded-full mt-2">
                                    Jadwal fleksibel
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Tuesday Thursday Evening -->
                    <div class="bg-white rounded-2xl p-6 shadow-md hover:shadow-xl transition-all duration-300 border border-gray-100">
                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center mr-4 flex-shrink-0">
                                <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-lg text-gray-900 mb-2">Selasa & Kamis (Sore)</h4>
                                <p class="text-gray-600 mb-1">19:00 - 20:30 WIB</p>
                                <span class="inline-block bg-indigo-50 text-indigo-700 text-xs font-medium px-3 py-1 rounded-full mt-2">
                                    Malam hari
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Saturday Morning -->
                    <div class="bg-white rounded-2xl p-6 shadow-md hover:shadow-xl transition-all duration-300 border border-gray-100">
                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center mr-4 flex-shrink-0">
                                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-lg text-gray-900 mb-2">Sabtu (Pagi)</h4>
                                <p class="text-gray-600 mb-1">08:00 - 09:30 WIB</p>
                                <span class="inline-block bg-yellow-50 text-yellow-700 text-xs font-medium px-3 py-1 rounded-full mt-2">
                                    Akhir pekan
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Saturday Afternoon -->
                    <div class="bg-white rounded-2xl p-6 shadow-md hover:shadow-xl transition-all duration-300 border border-gray-100">
                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center mr-4 flex-shrink-0">
                                <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-lg text-gray-900 mb-2">Sabtu (Siang)</h4>
                                <p class="text-gray-600 mb-1">13:00 - 14:30 WIB</p>
                                <span class="inline-block bg-orange-50 text-orange-700 text-xs font-medium px-3 py-1 rounded-full mt-2">
                                    Weekend special
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Additional Info -->
                <div class="mt-8 bg-blue-50 border border-blue-100 rounded-2xl p-6">
                    <div class="flex items-start">
                        <svg class="w-6 h-6 text-blue-600 mr-3 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-2">Informasi Penting:</h4>
                            <ul class="text-gray-700 space-y-1 text-sm">
                                <li>• Setiap kelas berlangsung selama 90 menit</li>
                                <li>• Maksimal 12 peserta per kelas untuk memastikan perhatian personal</li>
                                <li>• Tersedia kelas online dan offline (lokasi Jakarta Selatan)</li>
                                <li>• Rekaman sesi tersedia untuk peserta yang tidak bisa hadir</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section - Enhanced -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Cerita Transformasi Peserta Kami</h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Lebih dari 500 orang telah merasakan manfaat nyata dari program mindfulness kami
                </p>
            </div>
            
            <div class="max-w-6xl mx-auto grid md:grid-cols-3 gap-8">
                <!-- Testimonial 1 -->
                <div class="bg-gradient-to-br from-blue-50 to-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100">
                    <div class="flex mb-4">
                        @for($i = 0; $i < 5; $i++)
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                        </svg>
                        @endfor
                    </div>
                    <p class="text-gray-700 mb-6 leading-relaxed italic">
                        "Program ini benar-benar life-changing! Dalam 4 minggu, tingkat stres saya turun drastis. Saya jadi lebih tenang menghadapi deadline kerja dan bisa tidur lebih nyenyak."
                    </p>
                    <div class="flex items-center">
                        <div class="w-14 h-14 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center font-bold text-white text-xl">
                            S
                        </div>
                        <div class="ml-4">
                            <p class="font-bold text-gray-900">Sarah Andini</p>
                            <p class="text-sm text-gray-500">Marketing Manager, 32 tahun</p>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 2 -->
                <div class="bg-gradient-to-br from-purple-50 to-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100">
                    <div class="flex mb-4">
                        @for($i = 0; $i < 5; $i++)
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                        </svg>
                        @endfor
                    </div>
                    <p class="text-gray-700 mb-6 leading-relaxed italic">
                        "Psikolog yang membimbing sangat profesional dan empathetic. Teknik mindfulness yang diajarkan simple tapi powerful. Anxiety saya berkurang 80% setelah 6 minggu!"
                    </p>
                    <div class="flex items-center">
                        <div class="w-14 h-14 bg-gradient-to-br from-purple-400 to-purple-600 rounded-full flex items-center justify-center font-bold text-white text-xl">
                            B
                        </div>
                        <div class="ml-4">
                            <p class="font-bold text-gray-900">Budi Santoso</p>
                            <p class="text-sm text-gray-500">Mahasiswa S2, 26 tahun</p>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 3 -->
                <div class="bg-gradient-to-br from-green-50 to-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100">
                    <div class="flex mb-4">
                        @for($i = 0; $i < 5; $i++)
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                        </svg>
                        @endfor
                    </div>
                    <p class="text-gray-700 mb-6 leading-relaxed italic">
                        "Program Self-Compassion benar-benar membuka mata saya. Saya belajar untuk lebih mencintai diri sendiri dan tidak terlalu keras pada diri sendiri. Best investment ever!"
                    </p>
                    <div class="flex items-center">
                        <div class="w-14 h-14 bg-gradient-to-br from-green-400 to-green-600 rounded-full flex items-center justify-center font-bold text-white text-xl">
                            D
                        </div>
                        <div class="ml-4">
                            <p class="font-bold text-gray-900">Dina Wijaya</p>
                            <p class="text-sm text-gray-500">Entrepreneur, 35 tahun</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Video Testimonial CTA -->
            <div class="mt-12 text-center">
                <a href="#" class="inline-flex items-center text-blue-600 hover:text-blue-700 font-semibold">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Tonton Video Testimoni Lengkap
                </a>
            </div>
        </div>
    </section>

    <!-- Registration Form - Enhanced -->
    <section id="daftar" class="py-20 bg-gradient-to-b from-gray-50 to-white">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-4xl font-bold text-gray-900 mb-4">Daftar Sekarang</h2>
                    <p class="text-xl text-gray-600">
                        Ambil langkah pertama menuju kesehatan mental yang lebih baik
                    </p>
                </div>

                <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
                    <!-- Form Header -->
                    <div class="bg-gradient-to-r from-blue-600 to-purple-600 px-8 py-6">
                        <div class="flex items-center justify-between text-white">
                            <div>
                                <h3 class="text-2xl font-bold mb-1">Form Pendaftaran</h3>
                                <p class="text-blue-100">Isi data Anda dengan lengkap</p>
                            </div>
                            <div class="hidden md:block">
                                <svg class="w-16 h-16 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Success Message -->
                    @if(session('success'))
                    <div class="mx-8 mt-8 bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg">
                        <div class="flex">
                            <svg class="w-6 h-6 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <p class="text-green-700 font-medium">{{ session('success') }}</p>
                        </div>
                    </div>
                    @endif

                    <!-- Form Content -->
                    <form action="{{ route('mindfulness.register') }}" method="POST" class="p-8">
                        @csrf
                        <div class="space-y-6">
                            <!-- Name Field -->
                            <div>
                                <label class="block text-gray-900 font-semibold mb-2">
                                    Nama Lengkap <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="name" required
                                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-blue-500 transition-colors duration-300"
                                       placeholder="Contoh: John Doe">
                            </div>
                            
                            <!-- Email & Phone Row -->
                            <div class="grid md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-gray-900 font-semibold mb-2">
                                        Email <span class="text-red-500">*</span>
                                    </label>
                                    <input type="email" name="email" required
                                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-blue-500 transition-colors duration-300"
                                           placeholder="email@example.com">
                                </div>
                                
                                <div>
                                    <label class="block text-gray-900 font-semibold mb-2">
                                        No. Telepon <span class="text-red-500">*</span>
                                    </label>
                                    <input type="tel" name="phone" required
                                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-blue-500 transition-colors duration-300"
                                           placeholder="08xxxxxxxxxx">
                                </div>
                            </div>
                            
                            <!-- Program Selection -->
                            <div>
                                <label class="block text-gray-900 font-semibold mb-2">
                                    Pilih Program <span class="text-red-500">*</span>
                                </label>
                                <select name="program" required
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-blue-500 transition-colors duration-300 appearance-none bg-white">
                                    <option value="">-- Pilih Program yang Sesuai --</option>
                                    <option value="pemula">Mindfulness untuk Pemula (Rp 1.500.000)</option>
                                    <option value="kecemasan">Mindfulness untuk Mengatasi Kecemasan (Rp 2.200.000)</option>
                                    <option value="self-compassion">Mindfulness & Self-Compassion (Rp 2.800.000)</option>
                                </select>
                            </div>
                            
                            <!-- Schedule Selection -->
                            <div>
                                <label class="block text-gray-900 font-semibold mb-2">
                                    Pilih Jadwal <span class="text-red-500">*</span>
                                </label>
                                <select name="schedule" required
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-blue-500 transition-colors duration-300 appearance-none bg-white">
                                    <option value="">-- Pilih Waktu yang Sesuai --</option>
                                    <optgroup label="Senin & Rabu">
                                        <option value="senin-rabu-pagi">Pagi (07:00 - 08:30 WIB)</option>
                                        <option value="senin-rabu-sore">Sore (18:00 - 19:30 WIB)</option>
                                    </optgroup>
                                    <optgroup label="Selasa & Kamis">
                                        <option value="selasa-kamis-pagi">Pagi (09:00 - 10:30 WIB)</option>
                                        <option value="selasa-kamis-sore">Sore (19:00 - 20:30 WIB)</option>
                                    </optgroup>
                                    <optgroup label="Sabtu">
                                        <option value="sabtu-pagi">Pagi (08:00 - 09:30 WIB)</option>
                                        <option value="sabtu-siang">Siang (13:00 - 14:30 WIB)</option>
                                    </optgroup>
                                </select>
                            </div>
                            
                            <!-- Message Field -->
                            <div>
                                <label class="block text-gray-900 font-semibold mb-2">
                                    Pesan atau Pertanyaan (Opsional)
                                </label>
                                <textarea name="message" rows="4"
                                          class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-blue-500 transition-colors duration-300 resize-none"
                                          placeholder="Sampaikan pertanyaan, kebutuhan khusus, atau hal lain yang ingin Anda tanyakan..."></textarea>
                            </div>

                            <!-- Privacy Notice -->
                            <div class="bg-gray-50 rounded-xl p-4 border border-gray-200">
                                <div class="flex items-start">
                                    <svg class="w-5 h-5 text-gray-500 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                    </svg>
                                    <p class="text-sm text-gray-600">
                                        Data Anda aman dengan kami. Kami menjaga privasi dan kerahasiaan informasi Anda sesuai dengan kode etik psikologi.
                                    </p>
                                </div>
                            </div>
                            
                            <!-- Submit Button -->
                            <button type="submit"
                                    class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-4 rounded-xl font-bold text-lg hover:shadow-2xl hover:scale-[1.02] transition-all duration-300 flex items-center justify-center">
                                <span>Kirim Pendaftaran</span>
                                <svg class="w-6 h-6 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                </svg>
                            </button>

                            <!-- Contact Info -->
                            <div class="text-center text-sm text-gray-600 pt-4">
                                <p>Butuh bantuan? Hubungi kami di <a href="tel:+6281234567890" class="text-blue-600 font-semibold hover:underline">+62 812-3456-7890</a></p>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Trust Badges -->
                <div class="mt-12 grid grid-cols-2 md:grid-cols-4 gap-6">
                    <div class="text-center">
                        <div class="flex justify-center mb-2">
                            <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                        </div>
                        <p class="text-xs text-gray-600 font-medium">Terverifikasi HIMPSI</p>
                    </div>
                    <div class="text-center">
                        <div class="flex justify-center mb-2">
                            <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        </div>
                        <p class="text-xs text-gray-600 font-medium">Data Aman</p>
                    </div>
                    <div class="text-center">
                        <div class="flex justify-center mb-2">
                            <svg class="w-8 h-8 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <p class="text-xs text-gray-600 font-medium">Garansi 7 Hari</p>
                    </div>
                    <div class="text-center">
                        <div class="flex justify-center mb-2">
                            <svg class="w-8 h-8 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                            </svg>
                        </div>
                        <p class="text-xs text-gray-600 font-medium">Rating 4.9/5</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold text-gray-900 mb-4">Pertanyaan yang Sering Diajukan</h2>
                    <p class="text-xl text-gray-600">Temukan jawaban untuk pertanyaan Anda</p>
                </div>

                <div class="space-y-4">
                    <!-- FAQ Item 1 -->
                    <div class="bg-gray-50 rounded-2xl p-6 hover:bg-gray-100 transition-colors duration-300">
                        <h4 class="font-bold text-lg text-gray-900 mb-2">Apakah saya perlu pengalaman meditasi sebelumnya?</h4>
                        <p class="text-gray-600">Tidak perlu! Program kami dirancang untuk semua level, termasuk pemula yang belum pernah bermeditasi sebelumnya. Psikolog kami akan membimbing Anda step by step.</p>
                    </div>

                    <!-- FAQ Item 2 -->
                    <div class="bg-gray-50 rounded-2xl p-6 hover:bg-gray-100 transition-colors duration-300">
                        <h4 class="font-bold text-lg text-gray-900 mb-2">Bagaimana jika saya tidak bisa hadir di sesi tertentu?</h4>
                        <p class="text-gray-600">Semua sesi akan direkam dan tersedia untuk Anda. Anda juga bisa mengatur sesi makeup dengan psikolog untuk membahas materi yang terlewat.</p>
                    </div>

                    <!-- FAQ Item 3 -->
                    <div class="bg-gray-50 rounded-2xl p-6 hover:bg-gray-100 transition-colors duration-300">
                        <h4 class="font-bold text-lg text-gray-900 mb-2">Apakah tersedia kelas online?</h4>
                        <p class="text-gray-600">Ya! Kami menyediakan pilihan kelas online via Zoom dan offline di Jakarta Selatan. Kualitas bimbingan sama untuk kedua format.</p>
                    </div>

                    <!-- FAQ Item 4 -->
                    <div class="bg-gray-50 rounded-2xl p-6 hover:bg-gray-100 transition-colors duration-300">
                        <h4 class="font-bold text-lg text-gray-900 mb-2">Berapa lama untuk melihat hasil?</h4>
                        <p class="text-gray-600">Sebagian besar peserta melaporkan perubahan positif dalam 2-3 minggu pertama, seperti tidur lebih nyenyak dan lebih tenang. Hasil optimal biasanya terlihat setelah menyelesaikan program.</p>
                    </div>

                    <!-- FAQ Item 5 -->
                    <div class="bg-gray-50 rounded-2xl p-6 hover:bg-gray-100 transition-colors duration-300">
                        <h4 class="font-bold text-lg text-gray-900 mb-2">Apakah ada sertifikat setelah menyelesaikan program?</h4>
                        <p class="text-gray-600">Ya, peserta yang menyelesaikan minimal 80% sesi akan mendapatkan sertifikat penyelesaian yang ditandatangani oleh psikolog klinis.</p>
                    </div>

                    <!-- FAQ Item 6 -->
                    <div class="bg-gray-50 rounded-2xl p-6 hover:bg-gray-100 transition-colors duration-300">
                        <h4 class="font-bold text-lg text-gray-900 mb-2">Bagaimana sistem pembayarannya?</h4>
                        <p class="text-gray-600">Kami menerima pembayaran via transfer bank, e-wallet, dan kartu kredit. Tersedia juga opsi cicilan 0% untuk program 6 dan 8 minggu.</p>
                    </div>
                </div>

                <!-- Still have questions CTA -->
                <div class="mt-12 text-center bg-gradient-to-r from-blue-50 to-purple-50 rounded-2xl p-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Masih Ada Pertanyaan?</h3>
                    <p class="text-gray-600 mb-6">Tim kami siap membantu Anda menemukan program yang tepat</p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="https://wa.me/6282254876191" class="inline-flex items-center justify-center bg-green-500 text-white px-6 py-3 rounded-xl font-semibold hover:bg-green-600 transition-colors duration-300">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"></path>
                            </svg>
                            Chat via WhatsApp
                        </a>
                        <a href="mailto:info@healmymind.com" class="inline-flex items-center justify-center border-2 border-gray-300 text-gray-700 px-6 py-3 rounded-xl font-semibold hover:border-blue-600 hover:text-blue-600 transition-colors duration-300">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            Kirim Email
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Final CTA Section -->
    <section class="py-24 bg-gradient-to-br from-blue-600 via-purple-600 to-indigo-700 text-white relative overflow-hidden">
        <!-- Decorative elements -->
        <div class="absolute inset-0 bg-grid-pattern opacity-10"></div>
        <div class="absolute top-0 left-0 w-64 h-64 bg-white opacity-5 rounded-full -translate-x-1/2 -translate-y-1/2"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-white opacity-5 rounded-full translate-x-1/2 translate-y-1/2"></div>
        
        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="text-4xl md:text-5xl font-bold mb-6">
                    Mulai Perjalanan Mindfulness Anda Hari Ini
                </h2>
                <p class="text-xl md:text-2xl mb-4 text-blue-100">
                    Investasi terbaik adalah investasi untuk kesehatan mental Anda
                </p>
                <p class="text-lg mb-10 text-blue-200">
                    Bergabunglah dengan 500+ orang yang telah merasakan transformasi positif dalam hidup mereka
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4 justify-center mb-12">
                    <a href="#daftar" class="inline-flex items-center justify-center bg-white text-blue-600 px-8 py-4 rounded-xl font-bold text-lg hover:shadow-2xl hover:scale-105 transition-all duration-300">
                        Daftar Sekarang
                        <svg class="w-6 h-6 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </a>
                    <a href="#program" class="inline-flex items-center justify-center border-2 border-white text-white px-8 py-4 rounded-xl font-bold text-lg hover:bg-white hover:text-blue-600 transition-all duration-300">
                        Lihat Program
                    </a>
                </div>

                <!-- Mini Benefits -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 max-w-3xl mx-auto">
                    <div>
                        <div class="text-3xl font-bold mb-1">90 min</div>
                        <div class="text-sm text-blue-200">Per sesi</div>
                    </div>
                    <div>
                        <div class="text-3xl font-bold mb-1">12 org</div>
                        <div class="text-sm text-blue-200">Maks per kelas</div>
                    </div>
                    <div>
                        <div class="text-3xl font-bold mb-1">7 hari</div>
                        <div class="text-sm text-blue-200">Garansi</div>
                    </div>
                    <div>
                        <div class="text-3xl font-bold mb-1">4.9/5</div>
                        <div class="text-sm text-blue-200">Rating</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
.bg-grid-pattern {
    background-image: 
        linear-gradient(to right, rgba(255, 255, 255, 0.1) 1px, transparent 1px),
        linear-gradient(to bottom, rgba(255, 255, 255, 0.1) 1px, transparent 1px);
    background-size: 40px 40px;
}
</style>

@endsection