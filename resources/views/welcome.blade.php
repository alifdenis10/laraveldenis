<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SMKN 1 Kawali - Unggul, Terampil, Mandiri</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#fff7ed',
                            100: '#ffedd5',
                            200: '#fed7aa',
                            300: '#fdba74',
                            400: '#fb923c',
                            500: '#f97316', // Orange-500 (Main)
                            600: '#ea580c',
                            700: '#c2410c',
                            800: '#9a3412',
                            900: '#7c2d12',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .hero-pattern {
            background-color: #fff7ed;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23fb923c' fill-opacity='0.1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="antialiased bg-gray-50 text-gray-800">

    <!-- Navbar -->
    <nav class="fixed w-full z-50 bg-white/90 backdrop-blur-md shadow-sm transition-all duration-300" id="navbar">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="#" class="flex items-center gap-3">
                <div class="w-10 h-10 bg-primary-500 rounded-lg flex items-center justify-center text-white font-bold text-xl shadow-lg">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <span class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-primary-600 to-primary-400">
                    SMKN 1 Kawali
                </span>
            </a>
            <div class="hidden md:flex items-center gap-8 font-medium text-gray-600">
                <a href="#home" class="hover:text-primary-500 transition-colors">Beranda</a>
                <a href="#about" class="hover:text-primary-500 transition-colors">Tentang</a>
                <a href="#jurusan" class="hover:text-primary-500 transition-colors">Jurusan</a>
                <a href="#fasilitas" class="hover:text-primary-500 transition-colors">Fasilitas</a>
                <a href="#contact" class="hover:text-primary-500 transition-colors">Kontak</a>
            </div>
            <div class="hidden md:block">
                <a href="{{ route('siswa.index')}}" class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-full font-medium transition-all shadow-lg shadow-primary-500/30 transform hover:-translate-y-0.5">
                    Daftar Sekarang
                </a>
            </div>
            <!-- Mobile Menu Button -->
            <button class="md:hidden text-2xl text-gray-600 hover:text-primary-500">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden hero-pattern">
        <div class="container mx-auto px-6 relative z-10">
            <div class="flex flex-col lg:flex-row items-center gap-12">
                <div class="lg:w-1/2 text-center lg:text-left">
                    <span class="inline-block py-1 px-3 rounded-full bg-primary-100 text-primary-600 text-sm font-semibold mb-6 animate-pulse">
                        ✨ Penerimaan Peserta Didik Baru 2024
                    </span>
                    <h1 class="text-4xl lg:text-6xl font-bold leading-tight mb-6">
                        Mewujudkan Generasi <br>
                        <span class="text-primary-500">Unggul & Kompeten</span>
                    </h1>
                    <p class="text-lg text-gray-600 mb-8 leading-relaxed">
                        SMK Negeri 1 Kawali berkomitmen mencetak lulusan yang siap kerja, cerdas, dan berkarakter mulia dengan fasilitas modern dan kurikulum berbasis industri.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        <a href="#jurusan" class="px-8 py-4 bg-primary-500 hover:bg-primary-600 text-white rounded-xl font-semibold transition-all shadow-xl shadow-primary-500/30 flex items-center justify-center gap-2">
                            <span>Jelajahi Jurusan</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        <a href="#about" class="px-8 py-4 bg-white hover:bg-gray-50 text-gray-700 hover:text-primary-500 border border-gray-200 rounded-xl font-semibold transition-all flex items-center justify-center gap-2">
                            <i class="fa-solid fa-play-circle text-primary-500"></i>
                            <span>Profil Sekolah</span>
                        </a>
                    </div>
                    
                    <!-- Stats -->
                    <div class="grid grid-cols-3 gap-6 mt-12 border-t border-gray-200 pt-8">
                        <div>
                            <h4 class="text-3xl font-bold text-gray-800">1500+</h4>
                            <p class="text-gray-500 text-sm">Siswa Aktif</p>
                        </div>
                        <div>
                            <h4 class="text-3xl font-bold text-gray-800">85+</h4>
                            <p class="text-gray-500 text-sm">Staff Pengajar</p>
                        </div>
                        <div>
                            <h4 class="text-3xl font-bold text-gray-800">6</h4>
                            <p class="text-gray-500 text-sm">Kompetensi Keahlian</p>
                        </div>
                    </div>
                </div>
                
                <div class="lg:w-1/2 relative">
                    <div class="absolute -top-10 -right-10 w-72 h-72 bg-primary-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
                    <div class="absolute -bottom-10 -left-10 w-72 h-72 bg-orange-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000"></div>
                    
                    <div class="relative rounded-3xl overflow-hidden shadow-2xl border-4 border-white transform hover:scale-[1.02] transition-transform duration-500">
                        <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Siswa SMKN 1 Kawali" class="w-full h-auto object-cover">
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-8">
                            <p class="text-white font-medium italic">"Sekolah adalah tempat di mana masa depan dimulai."</p>
                        </div>
                    </div>
                    
                    <!-- Floating Card -->
                    <div class="absolute -bottom-6 -left-6 bg-white p-4 rounded-xl shadow-xl flex items-center gap-4 animate-bounce" style="animation-duration: 3s;">
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center text-green-500">
                            <i class="fa-solid fa-check-circle text-xl"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 font-semibold uppercase">Akreditasi</p>
                            <p class="text-lg font-bold text-gray-800">A (Unggul)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features / Values Section -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <h2 class="text-3xl font-bold mb-4">Kenapa Memilih <span class="text-primary-500">SMKN 1 Kawali?</span></h2>
                <div class="w-20 h-1 bg-primary-500 mx-auto rounded-full mb-6"></div>
                <p class="text-gray-600">Kami menyediakan lingkungan belajar yang kondusif dengan fasilitas berstandar industri untuk mendukung pengembangan potensi siswa.</p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Card 1 -->
                <div class="group p-8 rounded-2xl bg-gray-50 hover:bg-white border border-gray-100 hover:border-primary-100 hover:shadow-xl hover:shadow-primary-500/10 transition-all duration-300">
                    <div class="w-14 h-14 bg-primary-100 text-primary-500 rounded-xl flex items-center justify-center text-2xl mb-6 group-hover:bg-primary-500 group-hover:text-white transition-colors">
                        <i class="fa-solid fa-chalkboard-user"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 group-hover:text-primary-600 transition-colors">Guru Berkompeten</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Dididik oleh tenaga pengajar profesional dan tersertifikasi yang berpengalaman di bidangnya masing-masing.
                    </p>
                </div>
                
                <!-- Card 2 -->
                <div class="group p-8 rounded-2xl bg-gray-50 hover:bg-white border border-gray-100 hover:border-primary-100 hover:shadow-xl hover:shadow-primary-500/10 transition-all duration-300">
                    <div class="w-14 h-14 bg-primary-100 text-primary-500 rounded-xl flex items-center justify-center text-2xl mb-6 group-hover:bg-primary-500 group-hover:text-white transition-colors">
                        <i class="fa-solid fa-flask"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 group-hover:text-primary-600 transition-colors">Fasilitas Lengkap</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Laboratorium modern, bengkel standar industri, dan perpustakaan digital untuk menunjang pembelajaran.
                    </p>
                </div>
                
                <!-- Card 3 -->
                <div class="group p-8 rounded-2xl bg-gray-50 hover:bg-white border border-gray-100 hover:border-primary-100 hover:shadow-xl hover:shadow-primary-500/10 transition-all duration-300">
                    <div class="w-14 h-14 bg-primary-100 text-primary-500 rounded-xl flex items-center justify-center text-2xl mb-6 group-hover:bg-primary-500 group-hover:text-white transition-colors">
                        <i class="fa-solid fa-handshake"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 group-hover:text-primary-600 transition-colors">Kemitraan Industri</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Kerjasama luas dengan dunia usaha dan industri untuk penyaluran lulusan dan praktek kerja lapangan.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Jurusan Section -->
    <section id="jurusan" class="py-20 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-end mb-12">
                <div class="max-w-2xl">
                    <h2 class="text-3xl font-bold mb-4">Program <span class="text-primary-500">Keahlian</span></h2>
                    <p class="text-gray-600">Pilihan jurusan terbaik untuk masa depan karir Anda.</p>
                </div>
                <a href="#" class="hidden md:flex items-center gap-2 text-primary-600 font-semibold hover:text-primary-700 transition-colors">
                    Lihat Semua Jurusan <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Jurusan 1 -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                    <div class="h-48 overflow-hidden relative">
                        <div class="absolute inset-0 bg-black/20 group-hover:bg-black/10 transition-colors z-10"></div>
                        <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="TKJ" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute top-4 right-4 z-20 bg-white/90 backdrop-blur px-3 py-1 rounded-full text-xs font-bold text-primary-600">
                            TERFAVORIT
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-2 group-hover:text-primary-600 transition-colors">Teknik Komputer & Jaringan</h3>
                        <p class="text-gray-500 text-sm mb-4 line-clamp-2">Mempelajari perakitan komputer, instalasi jaringan, administrasi server, dan keamanan jaringan.</p>
                        <a href="#" class="inline-flex items-center text-primary-500 font-medium text-sm hover:underline">
                            Selengkapnya <i class="fa-solid fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>

                <!-- Jurusan 2 -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                    <div class="h-48 overflow-hidden relative">
                        <img src="https://images.unsplash.com/photo-1497215728101-856f4ea42174?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="OTKP" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-2 group-hover:text-primary-600 transition-colors">Manajemen Perkantoran</h3>
                        <p class="text-gray-500 text-sm mb-4 line-clamp-2">Mengkaji administrasi perkantoran, kearsipan, korespondensi, dan teknologi perkantoran.</p>
                        <a href="#" class="inline-flex items-center text-primary-500 font-medium text-sm hover:underline">
                            Selengkapnya <i class="fa-solid fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>

                <!-- Jurusan 3 -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                    <div class="h-48 overflow-hidden relative">
                        <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="AKL" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-2 group-hover:text-primary-600 transition-colors">Akuntansi</h3>
                        <p class="text-gray-500 text-sm mb-4 line-clamp-2">Fokus pada pembukuan, perpajakan, audit, dan aplikasi komputer akuntansi.</p>
                        <a href="#" class="inline-flex items-center text-primary-500 font-medium text-sm hover:underline">
                            Selengkapnya <i class="fa-solid fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="mt-8 text-center md:hidden">
                <a href="#" class="inline-block px-6 py-3 border border-primary-500 text-primary-500 rounded-lg font-medium hover:bg-primary-50 transition-colors">
                    Lihat Semua Jurusan
                </a>
            </div>
        </div>
    </section>

    <!-- Gallery / Activities Section -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <h2 class="text-3xl font-bold mb-4">Galeri <span class="text-primary-500">Kegiatan</span></h2>
                <p class="text-gray-600">Dokumentasi kegiatan siswa-siswi SMKN 1 Kawali baik akademik maupun non-akademik.</p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="space-y-4">
                    <div class="rounded-xl overflow-hidden h-40 md:h-64 shadow-lg">
                        <img src="https://images.unsplash.com/photo-1577896851231-70ef18881754?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" class="w-full h-full object-cover hover:scale-110 transition-transform duration-500 cursor-pointer">
                    </div>
                    <div class="rounded-xl overflow-hidden h-32 md:h-40 shadow-lg">
                        <img src="https://images.unsplash.com/photo-1511632765486-a01980e01a18?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" class="w-full h-full object-cover hover:scale-110 transition-transform duration-500 cursor-pointer">
                    </div>
                </div>
                <div class="space-y-4">
                    <div class="rounded-xl overflow-hidden h-32 md:h-40 shadow-lg">
                        <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" class="w-full h-full object-cover hover:scale-110 transition-transform duration-500 cursor-pointer">
                    </div>
                    <div class="rounded-xl overflow-hidden h-40 md:h-64 shadow-lg">
                        <img src="https://images.unsplash.com/photo-1560785496-ad09db421d01?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" class="w-full h-full object-cover hover:scale-110 transition-transform duration-500 cursor-pointer">
                    </div>
                </div>
                <div class="space-y-4">
                    <div class="rounded-xl overflow-hidden h-40 md:h-64 shadow-lg">
                        <img src="https://images.unsplash.com/photo-1544531586-fde5298cdd40?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" class="w-full h-full object-cover hover:scale-110 transition-transform duration-500 cursor-pointer">
                    </div>
                    <div class="rounded-xl overflow-hidden h-32 md:h-40 shadow-lg">
                        <img src="https://images.unsplash.com/photo-1524178232363-1fb2b075b955?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" class="w-full h-full object-cover hover:scale-110 transition-transform duration-500 cursor-pointer">
                    </div>
                </div>
                <div class="space-y-4">
                    <div class="rounded-xl overflow-hidden h-32 md:h-40 shadow-lg">
                        <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" class="w-full h-full object-cover hover:scale-110 transition-transform duration-500 cursor-pointer">
                    </div>
                    <div class="rounded-xl overflow-hidden h-40 md:h-64 shadow-lg">
                        <img src="https://images.unsplash.com/photo-1571260899304-425eee4c7efc?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" class="w-full h-full object-cover hover:scale-110 transition-transform duration-500 cursor-pointer">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-primary-600 relative overflow-hidden">
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"></div>
        <div class="container mx-auto px-6 relative z-10 text-center text-white">
            <h2 class="text-3xl md:text-5xl font-bold mb-6">Siap Menjadi Bagian Dari Kami?</h2>
            <p class="text-primary-100 text-lg mb-10 max-w-2xl mx-auto">Bergabunglah bersama ribuan siswa berprestasi lainnya dan mulai raih impianmu di SMKN 1 Kawali.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="#" class="px-8 py-4 bg-white text-primary-600 rounded-xl font-bold hover:bg-gray-100 transition-all shadow-lg transform hover:-translate-y-1">
                    Daftar PPDB Online
                </a>
                <a href="#" class="px-8 py-4 bg-transparent border-2 border-white text-white rounded-xl font-bold hover:bg-white/10 transition-all">
                    Hubungi Kami
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 pt-20 pb-10">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
                <!-- Brand -->
                <div>
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-primary-500 rounded-lg flex items-center justify-center text-white font-bold text-xl">
                            <i class="fa-solid fa-graduation-cap"></i>
                        </div>
                        <span class="text-2xl font-bold text-white">SMKN 1 Kawali</span>
                    </div>
                    <p class="text-gray-400 mb-6 leading-relaxed">
                        Mewujudkan insan  yang beriman, bertakwa, berakhlak mulia, cerdas, terampil, mandiri, dan berwawasan lingkungan.
                    </p>
                    <div class="flex gap-4">
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-primary-500 hover:text-white transition-all">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-primary-500 hover:text-white transition-all">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-primary-500 hover:text-white transition-all">
                            <i class="fa-brands fa-youtube"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Links -->
                <div>
                    <h4 class="text-white text-lg font-bold mb-6">Tautan Cepat</h4>
                    <ul class="space-y-4">
                        <li><a href="#" class="hover:text-primary-500 transition-colors">Profil Sekolah</a></li>
                        <li><a href="#" class="hover:text-primary-500 transition-colors">Visi & Misi</a></li>
                        <li><a href="#" class="hover:text-primary-500 transition-colors">Tenaga Pendidik</a></li>
                        <li><a href="#" class="hover:text-primary-500 transition-colors">Ekstrakurikuler</a></li>
                        <li><a href="#" class="hover:text-primary-500 transition-colors">Berita Terkini</a></li>
                    </ul>
                </div>
                
                <!-- Jurusan -->
                <div>
                    <h4 class="text-white text-lg font-bold mb-6">Program Keahlian</h4>
                    <ul class="space-y-4">
                        <li><a href="#" class="hover:text-primary-500 transition-colors">Teknik Komputer Jaringan</a></li>
                        <li><a href="#" class="hover:text-primary-500 transition-colors">Rekayasa Perangkat Lunak</a></li>
                        <li><a href="#" class="hover:text-primary-500 transition-colors">Otomatisasi Tata Kelola Perkantoran</a></li>
                        <li><a href="#" class="hover:text-primary-500 transition-colors">Akuntansi</a></li>
                        <li><a href="#" class="hover:text-primary-500 transition-colors">Bisnis Daring & Pemasaran</a></li>
                    </ul>
                </div>
                
                <!-- Contact -->
                <div>
                    <h4 class="text-white text-lg font-bold mb-6">Hubungi Kami</h4>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-location-dot mt-1 text-primary-500"></i>
                            <span>Jl. Talagasari No. 35, Kawali, Kab. Ciamis, Jawa Barat 46274</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-phone text-primary-500"></i>
                            <span>(0265) 791727</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-envelope text-primary-500"></i>
                            <span>info@smkn1kawali.sch.id</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-800 pt-8 text-center text-sm text-gray-500">
                <p>&copy; 2024 SMKN 1 Kawali. All rights reserved. Designed with <i class="fa-solid fa-heart text-red-500"></i></p>
            </div>
        </div>
    </footer>

    <!-- Script for Navbar Scroll Effect -->
    <script>
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 20) {
                navbar.classList.add('shadow-md');
                navbar.classList.add('bg-white/95');
                navbar.classList.remove('py-4');
                navbar.classList.add('py-2');
            } else {
                navbar.classList.remove('shadow-md');
                navbar.classList.remove('bg-white/95');
                navbar.classList.add('py-4');
                navbar.classList.remove('py-2');
            }
        });
    </script>
</body>
</html>
