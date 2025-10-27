@extends('layouts.app')

@section('title','Tentang - Aplikasi Sederhana')

@section('head')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
        }
        
        .timeline-item {
            position: relative;
            padding-left: 2rem;
        }
        
        .timeline-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0.5rem;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #3b82f6;
        }
        
        .timeline-item::after {
            content: '';
            position: absolute;
            left: 5px;
            top: 1.5rem;
            width: 2px;
            height: calc(100% - 1rem);
            background: #d1d5db;
        }
        
        .timeline-item:last-child::after {
            display: none;
        }
    </style>
@endsection

@section('content')
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-blue-500 to-blue-600 text-white py-16">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-6">Tentang Kami</h1>
            <p class="text-xl mb-8 max-w-2xl mx-auto">
                Mengenal lebih dalam tentang aplikasi sederhana ini, 
                tujuan pembuatannya, dan nilai-nilai yang kami pegang.
            </p>
        </div>
    </section>

    <!-- About Content Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-3xl font-bold text-gray-800 mb-6">Apa Itu SimpleApp?</h2>
                    <p class="text-gray-600 mb-4">
                        SimpleApp adalah aplikasi web sederhana yang dikembangkan sebagai project demonstrasi 
                        untuk mempelajari pengembangan web modern menggunakan framework CSS Tailwind dan konsep 
                        pengembangan yang terstruktur.
                    </p>
                    <p class="text-gray-600 mb-4">
                        Aplikasi ini dirancang dengan filosofi "less is more" - memberikan pengalaman pengguna 
                        yang intuitif dan menyenangkan tanpa kompleksitas yang tidak perlu.
                    </p>
                    <p class="text-gray-600 mb-6">
                        Meskipun sederhana, SimpleApp memiliki semua komponen dasar yang diperlukan dalam 
                        pengembangan aplikasi web modern, termasuk halaman beranda, blog, kontak, dan tentang kami.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="/contact" class="bg-blue-500 text-white font-semibold py-3 px-6 rounded-lg shadow-md hover:bg-blue-600 hover:shadow-lg transition-all text-center">
                            <i class="fas fa-envelope mr-2"></i> Hubungi Kami
                        </a>
                        <a href="/" class="bg-gray-100 text-gray-700 font-semibold py-3 px-6 rounded-lg hover:bg-gray-200 transition-all text-center">
                            <i class="fas fa-home mr-2"></i> Kembali ke Beranda
                        </a>
                    </div>
                </div>
                
                <div class="bg-gradient-to-br from-blue-50 to-indigo-100 rounded-2xl p-8">
                    <div class="bg-white rounded-xl p-6 shadow-sm">
                        <h3 class="text-xl font-bold text-gray-800 mb-4">Filosofi Kami</h3>
                        <div class="space-y-4">
                            <div class="flex items-start">
                                <div class="bg-blue-100 text-blue-600 p-2 rounded-lg mr-4">
                                    <i class="fas fa-lightbulb"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-800">Sederhana</h4>
                                    <p class="text-gray-600 text-sm mt-1">Fokus pada esensi tanpa komplikasi yang tidak perlu</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="bg-green-100 text-green-600 p-2 rounded-lg mr-4">
                                    <i class="fas fa-rocket"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-800">Cepat</h4>
                                    <p class="text-gray-600 text-sm mt-1">Optimalkan performa untuk pengalaman terbaik</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="bg-purple-100 text-purple-600 p-2 rounded-lg mr-4">
                                    <i class="fas fa-heart"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-800">Ramah Pengguna</h4>
                                    <p class="text-gray-600 text-sm mt-1">Desain intuitif yang mudah digunakan siapa saja</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision Section -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Misi & Visi</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Arah dan tujuan pengembangan SimpleApp</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-white rounded-xl p-6 card-hover shadow-sm">
                    <div class="bg-blue-100 text-blue-600 w-14 h-14 rounded-xl flex items-center justify-center mb-4">
                        <i class="fas fa-bullseye text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Misi Kami</h3>
                    <ul class="space-y-3 text-gray-600">
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                            <span>Menyediakan platform sederhana untuk mencatat ide dan menerima pesan</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                            <span>Memberikan contoh implementasi yang baik untuk pemula dalam pengembangan web</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                            <span>Mendorong praktik pengembangan web yang bersih dan terstruktur</span>
                        </li>
                    </ul>
                </div>
                
                <div class="bg-white rounded-xl p-6 card-hover shadow-sm">
                    <div class="bg-purple-100 text-purple-600 w-14 h-14 rounded-xl flex items-center justify-center mb-4">
                        <i class="fas fa-eye text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Visi Kami</h3>
                    <ul class="space-y-3 text-gray-600">
                        <li class="flex items-start">
                            <i class="fas fa-star text-yellow-500 mr-2 mt-1"></i>
                            <span>Menjadi contoh aplikasi demo yang inspiratif bagi developer pemula</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-star text-yellow-500 mr-2 mt-1"></i>
                            <span>Menginspirasi pembuatan aplikasi yang fokus pada pengalaman pengguna</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-star text-yellow-500 mr-2 mt-1"></i>
                            <span>Berkontribusi pada ekosistem pengembangan web yang lebih baik</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Technology Stack Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Teknologi yang Digunakan</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">SimpleApp dibangun dengan teknologi modern yang powerful</p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="bg-gray-50 rounded-xl p-6 text-center card-hover border border-gray-200">
                    <div class="bg-blue-500 text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fab fa-laravel text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Laravel</h3>
                    <p class="text-gray-600 text-sm mt-2">PHP Framework untuk web artisans</p>
                </div>
                
                <div class="bg-gray-50 rounded-xl p-6 text-center card-hover border border-gray-200">
                    <div class="bg-cyan-500 text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fab fa-css3-alt text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Tailwind CSS</h3>
                    <p class="text-gray-600 text-sm mt-2">Utility-first CSS framework</p>
                </div>
                
                <div class="bg-gray-50 rounded-xl p-6 text-center card-hover border border-gray-200">
                    <div class="bg-yellow-500 text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fab fa-js-square text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">JavaScript</h3>
                    <p class="text-gray-600 text-sm mt-2">Bahasa pemrograman untuk web interaktif</p>
                </div>
                
                <div class="bg-gray-50 rounded-xl p-6 text-center card-hover border border-gray-200">
                    <div class="bg-green-500 text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-database text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">MySQL</h3>
                    <p class="text-gray-600 text-sm mt-2">Sistem manajemen database relational</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Development Timeline -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Perkembangan SimpleApp</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Perjalanan pengembangan aplikasi dari awal hingga sekarang</p>
            </div>
            
            <div class="max-w-3xl mx-auto">
                <div class="space-y-8">
                    <div class="timeline-item">
                        <div class="bg-white rounded-xl p-6 shadow-sm">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-4">
                                <h3 class="text-xl font-bold text-gray-800">Ide Awal</h3>
                                <span class="text-blue-600 font-medium bg-blue-100 px-3 py-1 rounded-full text-sm mt-2 sm:mt-0">Januari 2023</span>
                            </div>
                            <p class="text-gray-600">
                                Konsep SimpleApp dimulai dari kebutuhan akan aplikasi catatan sederhana 
                                yang mudah digunakan dan dikembangkan lebih lanjut.
                            </p>
                        </div>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="bg-white rounded-xl p-6 shadow-sm">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-4">
                                <h3 class="text-xl font-bold text-gray-800">Pengembangan Awal</h3>
                                <span class="text-blue-600 font-medium bg-blue-100 px-3 py-1 rounded-full text-sm mt-2 sm:mt-0">Maret 2023</span>
                            </div>
                            <p class="text-gray-600">
                                Proses coding dimulai dengan membuat struktur dasar aplikasi, 
                                halaman beranda, dan sistem routing.
                            </p>
                        </div>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="bg-white rounded-xl p-6 shadow-sm">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-4">
                                <h3 class="text-xl font-bold text-gray-800">Penyempurnaan UI/UX</h3>
                                <span class="text-blue-600 font-medium bg-blue-100 px-3 py-1 rounded-full text-sm mt-2 sm:mt-0">Mei 2023</span>
                            </div>
                            <p class="text-gray-600">
                                Fokus pada peningkatan antarmuka pengguna dan pengalaman menggunakan 
                                aplikasi dengan menerapkan desain modern.
                            </p>
                        </div>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="bg-white rounded-xl p-6 shadow-sm">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-4">
                                <h3 class="text-xl font-bold text-gray-800">Peluncuran</h3>
                                <span class="text-blue-600 font-medium bg-blue-100 px-3 py-1 rounded-full text-sm mt-2 sm:mt-0">Juli 2023</span>
                            </div>
                            <p class="text-gray-600">
                                SimpleApp resmi diluncurkan sebagai project open source yang 
                                dapat digunakan dan dikembangkan oleh siapa saja.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-gradient-to-r from-blue-500 to-blue-600 text-white">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-4">Tertarik dengan SimpleApp?</h2>
            <p class="text-xl mb-8 max-w-2xl mx-auto text-blue-100">
                Mulai gunakan aplikasi ini sekarang atau pelajari lebih lanjut tentang pengembangannya.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="/" class="bg-white text-blue-600 font-semibold py-3 px-8 rounded-lg shadow-lg hover:shadow-xl transition-all">
                    <i class="fas fa-rocket mr-2"></i> Mulai Sekarang
                </a>
                <a href="/contact" class="border-2 border-white text-white font-semibold py-3 px-8 rounded-lg hover:bg-white hover:bg-opacity-10 transition-all">
                    <i class="fas fa-code mr-2"></i> Pelajari Kodenya
                </a>
            </div>
        </div>
    </section>
@endsection