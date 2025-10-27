@extends('layouts.app')

@section('title','Blog - Aplikasi Sederhana')

@section('head')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-5px); }
        .btn-primary { transition: all 0.3s ease; }
        .btn-primary:hover { transform: translateY(-2px); }
        .btn-outline { transition: all 0.3s ease; }
        .btn-outline:hover { transform: translateY(-2px); }
        .blog-card { transition: all 0.3s ease; }
        .blog-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04); }
        .tag { transition: all 0.2s ease; }
        .tag:hover { transform: scale(1.05); }
    </style>
@endsection

@section('content')
        <!-- Hero Section -->
        <section class="bg-gradient-to-r from-blue-500 to-blue-600 text-white py-16">
            <div class="container mx-auto px-4 text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-6">Blog SimpleApp</h1>
                <p class="text-xl mb-8 max-w-2xl mx-auto">
                    Temukan artikel, tips, dan pembaruan terbaru tentang pengembangan web, 
                    produktivitas, dan teknologi.
                </p>
                <div class="max-w-md mx-auto">
                    <div class="relative">
                        <input type="text" placeholder="Cari artikel..." class="w-full px-4 py-3 pl-12 rounded-lg text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-300">
                        <i class="fas fa-search absolute left-4 top-3.5 text-gray-400"></i>
                    </div>
                </div>
            </div>
        </section>

        <!-- Blog Content Section -->
        <section class="py-16 bg-white">
            <div class="container mx-auto px-4">
                <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                    <!-- Main Blog Content -->
                    <div class="lg:col-span-3">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
                            <h2 class="text-2xl font-bold text-gray-800 mb-4 md:mb-0">Artikel Terbaru</h2>
                            <div class="flex space-x-2">
                                <button class="bg-blue-500 text-white px-4 py-2 rounded-lg text-sm font-medium">Terbaru</button>
                                <button class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-300">Populer</button>
                                <button class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-300">Rekomendasi</button>
                            </div>
                        </div>
                        
                        <!-- Blog Posts Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Blog Post 1 -->
                            <article class="bg-white rounded-xl border border-gray-200 overflow-hidden blog-card">
                                <div class="h-48 bg-gradient-to-r from-blue-400 to-blue-600 relative">
                                    <div class="absolute top-4 left-4">
                                        <span class="bg-blue-500 text-white px-3 py-1 rounded-full text-xs font-medium tag">Tutorial</span>
                                    </div>
                                    <div class="absolute bottom-4 left-4">
                                        <span class="bg-white bg-opacity-20 backdrop-blur-sm text-white px-3 py-1 rounded-full text-xs font-medium">10 menit membaca</span>
                                    </div>
                                </div>
                                <div class="p-6">
                                    <div class="flex items-center text-sm text-gray-500 mb-3">
                                        <span><i class="far fa-calendar mr-1"></i> 15 Juli 2023</span>
                                        <span class="mx-2">•</span>
                                        <span><i class="far fa-user mr-1"></i> YuukiYuna</span>
                                    </div>
                                    <h3 class="text-xl font-bold text-gray-800 mb-3">Cara Membuat Aplikasi Web Sederhana dengan Laravel dan Tailwind CSS</h3>
                                    <p class="text-gray-600 mb-4">Pelajari langkah demi langkah membuat aplikasi web modern dari nol menggunakan framework Laravel dan Tailwind CSS untuk styling.</p>
                                    <div class="flex justify-between items-center">
                                        <a href="#" class="text-blue-600 font-medium hover:text-blue-800 transition-colors flex items-center">
                                            Baca Selengkapnya <i class="fas fa-arrow-right ml-1 text-sm"></i>
                                        </a>
                                        <div class="flex items-center text-gray-500">
                                            <i class="far fa-comment mr-1"></i>
                                            <span class="text-sm">5</span>
                                        </div>
                                    </div>
                                </div>
                            </article>
                            
                            <!-- Blog Post 2 -->
                            <article class="bg-white rounded-xl border border-gray-200 overflow-hidden blog-card">
                                <div class="h-48 bg-gradient-to-r from-purple-400 to-purple-600 relative">
                                    <div class="absolute top-4 left-4">
                                        <span class="bg-purple-500 text-white px-3 py-1 rounded-full text-xs font-medium tag">Tips</span>
                                    </div>
                                    <div class="absolute bottom-4 left-4">
                                        <span class="bg-white bg-opacity-20 backdrop-blur-sm text-white px-3 py-1 rounded-full text-xs font-medium">7 menit membaca</span>
                                    </div>
                                </div>
                                <div class="p-6">
                                    <div class="flex items-center text-sm text-gray-500 mb-3">
                                        <span><i class="far fa-calendar mr-1"></i> 10 Juli 2023</span>
                                        <span class="mx-2">•</span>
                                        <span><i class="far fa-user mr-1"></i> YuukiYuna</span>
                                    </div>
                                    <h3 class="text-xl font-bold text-gray-800 mb-3">10 Tips Meningkatkan Produktivitas dalam Pengembangan Web</h3>
                                    <p class="text-gray-600 mb-4">Temukan strategi dan alat yang dapat membantu Anda bekerja lebih efisien dan menghasilkan kode yang lebih baik dalam waktu singkat.</p>
                                    <div class="flex justify-between items-center">
                                        <a href="#" class="text-blue-600 font-medium hover:text-blue-800 transition-colors flex items-center">
                                            Baca Selengkapnya <i class="fas fa-arrow-right ml-1 text-sm"></i>
                                        </a>
                                        <div class="flex items-center text-gray-500">
                                            <i class="far fa-comment mr-1"></i>
                                            <span class="text-sm">12</span>
                                        </div>
                                    </div>
                                </div>
                            </article>
                            
                            <!-- Blog Post 3 -->
                            <article class="bg-white rounded-xl border border-gray-200 overflow-hidden blog-card">
                                <div class="h-48 bg-gradient-to-r from-green-400 to-green-600 relative">
                                    <div class="absolute top-4 left-4">
                                        <span class="bg-green-500 text-white px-3 py-1 rounded-full text-xs font-medium tag">Teknologi</span>
                                    </div>
                                    <div class="absolute bottom-4 left-4">
                                        <span class="bg-white bg-opacity-20 backdrop-blur-sm text-white px-3 py-1 rounded-full text-xs font-medium">15 menit membaca</span>
                                    </div>
                                </div>
                                <div class="p-6">
                                    <div class="flex items-center text-sm text-gray-500 mb-3">
                                        <span><i class="far fa-calendar mr-1"></i> 5 Juli 2023</span>
                                        <span class="mx-2">•</span>
                                        <span><i class="far fa-user mr-1"></i> YuukiYuna</span>
                                    </div>
                                    <h3 class="text-xl font-bold text-gray-800 mb-3">Mengenal Lebih Dalam Tentang Tailwind CSS dan Keunggulannya</h3>
                                    <p class="text-gray-600 mb-4">Jelajahi framework CSS utility-first yang sedang populer dan temukan mengapa banyak developer beralih ke Tailwind CSS.</p>
                                    <div class="flex justify-between items-center">
                                        <a href="#" class="text-blue-600 font-medium hover:text-blue-800 transition-colors flex items-center">
                                            Baca Selengkapnya <i class="fas fa-arrow-right ml-1 text-sm"></i>
                                        </a>
                                        <div class="flex items-center text-gray-500">
                                            <i class="far fa-comment mr-1"></i>
                                            <span class="text-sm">8</span>
                                        </div>
                                    </div>
                                </div>
                            </article>
                            
                            <!-- Blog Post 4 -->
                            <article class="bg-white rounded-xl border border-gray-200 overflow-hidden blog-card">
                                <div class="h-48 bg-gradient-to-r from-yellow-400 to-yellow-600 relative">
                                    <div class="absolute top-4 left-4">
                                        <span class="bg-yellow-500 text-white px-3 py-1 rounded-full text-xs font-medium tag">Update</span>
                                    </div>
                                    <div class="absolute bottom-4 left-4">
                                        <span class="bg-white bg-opacity-20 backdrop-blur-sm text-white px-3 py-1 rounded-full text-xs font-medium">5 menit membaca</span>
                                    </div>
                                </div>
                                <div class="p-6">
                                    <div class="flex items-center text-sm text-gray-500 mb-3">
                                        <span><i class="far fa-calendar mr-1"></i> 1 Juli 2023</span>
                                        <span class="mx-2">•</span>
                                        <span><i class="far fa-user mr-1"></i> YuukiYuna</span>
                                    </div>
                                    <h3 class="text-xl font-bold text-gray-800 mb-3">Pembaruan SimpleApp: Fitur Baru dan Perbaikan</h3>
                                    <p class="text-gray-600 mb-4">Simak pembaruan terbaru pada SimpleApp termasuk penambahan fitur, perbaikan bug, dan peningkatan performa.</p>
                                    <div class="flex justify-between items-center">
                                        <a href="#" class="text-blue-600 font-medium hover:text-blue-800 transition-colors flex items-center">
                                            Baca Selengkapnya <i class="fas fa-arrow-right ml-1 text-sm"></i>
                                        </a>
                                        <div class="flex items-center text-gray-500">
                                            <i class="far fa-comment mr-1"></i>
                                            <span class="text-sm">3</span>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        </div>
                        
                        <!-- Pagination -->
                        <div class="flex justify-center mt-12">
                            <nav class="flex items-center space-x-2">
                                <a href="#" class="px-3 py-2 rounded-lg bg-blue-500 text-white font-medium">1</a>
                                <a href="#" class="px-3 py-2 rounded-lg bg-gray-200 text-gray-700 font-medium hover:bg-gray-300">2</a>
                                <a href="#" class="px-3 py-2 rounded-lg bg-gray-200 text-gray-700 font-medium hover:bg-gray-300">3</a>
                                <a href="#" class="px-3 py-2 rounded-lg bg-gray-200 text-gray-700 font-medium hover:bg-gray-300">
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            </nav>
                        </div>
                    </div>
                    
                    <!-- Sidebar -->
                    <div class="lg:col-span-1">
                        <!-- About Blog -->
                        <div class="bg-blue-50 rounded-xl p-6 mb-8 border border-blue-100">
                            <h3 class="font-bold text-gray-800 mb-3">Tentang Blog Ini</h3>
                            <p class="text-gray-600 text-sm mb-4">Blog SimpleApp berisi artikel tentang pengembangan web, tips produktivitas, pembaruan aplikasi, dan teknologi terkini.</p>
                            <a href="/about" class="text-blue-600 text-sm font-medium hover:underline flex items-center">
                                Selengkapnya <i class="fas fa-arrow-right ml-1 text-xs"></i>
                            </a>
                        </div>
                        
                        <!-- Categories -->
                        <div class="bg-white rounded-xl p-6 border border-gray-200 mb-8">
                            <h3 class="font-bold text-gray-800 mb-4">Kategori</h3>
                            <ul class="space-y-3">
                                <li>
                                    <a href="#" class="flex justify-between text-gray-700 hover:text-blue-600 transition-colors">
                                        <span>Tutorial</span>
                                        <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded-full text-xs">5</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="flex justify-between text-gray-700 hover:text-blue-600 transition-colors">
                                        <span>Tips</span>
                                        <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded-full text-xs">3</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="flex justify-between text-gray-700 hover:text-blue-600 transition-colors">
                                        <span>Teknologi</span>
                                        <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded-full text-xs">7</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="flex justify-between text-gray-700 hover:text-blue-600 transition-colors">
                                        <span>Update</span>
                                        <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded-full text-xs">2</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="flex justify-between text-gray-700 hover:text-blue-600 transition-colors">
                                        <span>Lainnya</span>
                                        <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded-full text-xs">4</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        
                        <!-- Popular Posts -->
                        <div class="bg-white rounded-xl p-6 border border-gray-200">
                            <h3 class="font-bold text-gray-800 mb-4">Artikel Populer</h3>
                            <div class="space-y-4">
                                <div class="flex items-start">
                                    <div class="bg-blue-100 text-blue-600 w-10 h-10 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                                        <i class="fas fa-fire text-sm"></i>
                                    </div>
                                    <div>
                                        <a href="#" class="font-medium text-gray-800 hover:text-blue-600 transition-colors text-sm line-clamp-2">Cara Membuat Aplikasi Web Sederhana dengan Laravel</a>
                                        <p class="text-gray-500 text-xs mt-1">15 Juli 2023</p>
                                    </div>
                                </div>
                                <div class="flex items-start">
                                    <div class="bg-green-100 text-green-600 w-10 h-10 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                                        <i class="fas fa-star text-sm"></i>
                                    </div>
                                    <div>
                                        <a href="#" class="font-medium text-gray-800 hover:text-blue-600 transition-colors text-sm line-clamp-2">10 Tips Meningkatkan Produktivitas Developer</a>
                                        <p class="text-gray-500 text-xs mt-1">10 Juli 2023</p>
                                    </div>
                                </div>
                                <div class="flex items-start">
                                    <div class="bg-purple-100 text-purple-600 w-10 h-10 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                                        <i class="fas fa-eye text-sm"></i>
                                    </div>
                                    <div>
                                        <a href="#" class="font-medium text-gray-800 hover:text-blue-600 transition-colors text-sm line-clamp-2">Mengenal Lebih Dalam Tailwind CSS</a>
                                        <p class="text-gray-500 text-xs mt-1">5 Juli 2023</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Newsletter -->
                        <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl p-6 mt-8 text-white">
                            <h3 class="font-bold mb-3">Berlangganan Newsletter</h3>
                            <p class="text-blue-100 text-sm mb-4">Dapatkan update terbaru dan artikel langsung ke email Anda.</p>
                            <form class="space-y-3">
                                <input type="email" placeholder="Alamat email Anda" class="w-full px-4 py-2 rounded-lg text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-300">
                                <button type="submit" class="w-full bg-white text-blue-600 font-semibold py-2 rounded-lg hover:bg-gray-100 transition-colors">
                                    Berlangganan
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-16 bg-gradient-to-r from-blue-500 to-blue-600 text-white">
            <div class="container mx-auto px-4 text-center">
                <h2 class="text-3xl font-bold mb-4">Tertarik dengan Konten Kami?</h2>
                <p class="text-xl mb-8 max-w-2xl mx-auto text-blue-100">
                    Jangan lewatkan artikel menarik lainnya. Berlangganan newsletter untuk mendapatkan update terbaru.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="/contact" class="bg-white text-blue-600 font-semibold py-3 px-8 rounded-lg shadow-lg hover:shadow-xl transition-all">
                        <i class="fas fa-envelope mr-2"></i> Hubungi Kami
                    </a>
                    <a href="/" class="border-2 border-white text-white font-semibold py-3 px-8 rounded-lg hover:bg-white hover:bg-opacity-10 transition-all">
                        <i class="fas fa-home mr-2"></i> Kembali ke Beranda
                    </a>
                </div>
            </div>
        </section>
    </main>

@endsection