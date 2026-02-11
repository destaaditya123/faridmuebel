<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farid Muebel - Furniture Berkualitas Premium</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2C1810;
            --secondary: #8B6F47;
            --accent: #D4A574;
            --light: #F5F1ED;
            --white: #FFFFFF;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Outfit', sans-serif;
            background: var(--light);
            color: var(--primary);
            overflow-x: hidden;
        }
        
        h1, h2, h3, h4 {
            font-family: 'Playfair Display', serif;
        }
        
        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .animate-fadeInUp {
            animation: fadeInUp 0.8s ease-out forwards;
        }
        
        .animate-fadeIn {
            animation: fadeIn 1s ease-out forwards;
        }
        
        .animate-slideInLeft {
            animation: slideInLeft 0.8s ease-out forwards;
        }
        
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }
        .delay-400 { animation-delay: 0.4s; }
        .delay-500 { animation-delay: 0.5s; }
        
        /* Custom gradient background */
        .bg-gradient-warm {
            background: linear-gradient(135deg, #F5F1ED 0%, #E8DED2 100%);
        }
        
        /* Hover effects */
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .hover-lift:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(44, 24, 16, 0.15);
        }
        
        .btn-primary {
            background: var(--primary);
            color: var(--white);
            padding: 1rem 2.5rem;
            border-radius: 0.5rem;
            font-weight: 500;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            border: 2px solid var(--primary);
        }
        
        .btn-primary:hover {
            background: transparent;
            color: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(44, 24, 16, 0.2);
        }
        
        .btn-outline {
            background: transparent;
            color: var(--primary);
            padding: 1rem 2.5rem;
            border-radius: 0.5rem;
            font-weight: 500;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            border: 2px solid var(--primary);
        }
        
        .btn-outline:hover {
            background: var(--primary);
            color: var(--white);
            transform: translateY(-2px);
        }
        
        /* Navbar scroll effect */
        .navbar-scrolled {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }
        
        /* Product card overlay */
        .product-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(44, 24, 16, 0.9), transparent);
            opacity: 0;
            transition: opacity 0.3s ease;
            padding: 2rem;
        }
        
        .product-card:hover .product-overlay {
            opacity: 1;
        }
        
        /* Texture overlay */
        .texture-overlay {
            position: relative;
        }
        
        .texture-overlay::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url("data:image/svg+xml,%3Csvg width='100' height='100' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.03'/%3E%3C/svg%3E");
            pointer-events: none;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav id="navbar" class="fixed w-full z-50 transition-all duration-300">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <div class="w-12 h-12 bg-primary rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold text-xl">FM</span>
                    </div>
                    <h1 class="text-2xl font-bold text-primary">Farid Muebel</h1>
                </div>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#home" class="text-primary hover:text-secondary transition-colors font-medium">Home</a>
                    <a href="#about" class="text-primary hover:text-secondary transition-colors font-medium">Tentang</a>
                    <a href="#products" class="text-primary hover:text-secondary transition-colors font-medium">Produk</a>
                    <a href="#gallery" class="text-primary hover:text-secondary transition-colors font-medium">Galeri</a>
                    <a href="#contact" class="text-primary hover:text-secondary transition-colors font-medium">Kontak</a>
                </div>
                
                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="md:hidden text-primary">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
            
            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden mt-4 pb-4">
                <a href="#home" class="block py-2 text-primary hover:text-secondary transition-colors font-medium">Home</a>
                <a href="#about" class="block py-2 text-primary hover:text-secondary transition-colors font-medium">Tentang</a>
                <a href="#products" class="block py-2 text-primary hover:text-secondary transition-colors font-medium">Produk</a>
                <a href="#gallery" class="block py-2 text-primary hover:text-secondary transition-colors font-medium">Galeri</a>
                <a href="#contact" class="block py-2 text-primary hover:text-secondary transition-colors font-medium">Kontak</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="min-h-screen flex items-center bg-gradient-warm texture-overlay pt-20">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div class="space-y-6 opacity-0 animate-fadeInUp">
                    <h1 class="text-5xl md:text-7xl font-bold leading-tight text-primary">
                        Keindahan dalam<br>
                        <span class="text-secondary">Setiap Detail</span>
                    </h1>
                    <p class="text-xl text-gray-700 leading-relaxed">
                        Ciptakan ruang impian Anda dengan furniture berkualitas premium yang menggabungkan estetika modern dan kenyamanan maksimal.
                    </p>
                    <div class="flex flex-wrap gap-4 pt-4">
                        <a href="#products" class="btn-primary">Jelajahi Koleksi</a>
                        <a href="#contact" class="btn-outline">Hubungi Kami</a>
                    </div>
                </div>
                
                <div class="relative opacity-0 animate-fadeInUp delay-200">
                    <div class="relative rounded-3xl overflow-hidden shadow-2xl transform hover:scale-105 transition-transform duration-500">
                        <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=800&h=1000&fit=crop" 
                             alt="Living Room" 
                             class="w-full h-[500px] object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-primary/30 to-transparent"></div>
                    </div>
                    <div class="absolute -bottom-6 -left-6 bg-white p-6 rounded-2xl shadow-xl opacity-0 animate-fadeInUp delay-400">
                        <p class="text-3xl font-bold text-primary">15+</p>
                        <p class="text-gray-600">Tahun Pengalaman</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-24 bg-white">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-2 gap-16 items-center">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?w=800&h=600&fit=crop" 
                         alt="Furniture Workshop" 
                         class="rounded-3xl shadow-2xl w-full">
                    <div class="absolute -top-6 -right-6 bg-accent/20 w-full h-full rounded-3xl -z-10"></div>
                </div>
                
                <div class="space-y-6">
                    <h2 class="text-5xl font-bold text-primary">Tentang Farid Muebel</h2>
                    <p class="text-lg text-gray-700 leading-relaxed">
                        Sejak 2009, Farid Muebel telah menjadi pilihan utama untuk furniture berkualitas premium. Kami menghadirkan perpaduan sempurna antara desain kontemporer, keahlian tradisional, dan material terbaik.
                    </p>
                    <p class="text-lg text-gray-700 leading-relaxed">
                        Setiap produk kami dirancang dengan teliti untuk memberikan kenyamanan maksimal dan estetika yang memukau, menjadikan rumah Anda lebih dari sekadar tempat tinggal.
                    </p>
                    
                    <div class="grid grid-cols-2 gap-6 pt-6">
                        <div class="bg-light p-6 rounded-xl hover-lift">
                            <h3 class="text-3xl font-bold text-secondary mb-2">500+</h3>
                            <p class="text-gray-700">Pelanggan Puas</p>
                        </div>
                        <div class="bg-light p-6 rounded-xl hover-lift">
                            <h3 class="text-3xl font-bold text-secondary mb-2">100%</h3>
                            <p class="text-gray-700">Garansi Kualitas</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section id="products" class="py-24 bg-gradient-warm">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-5xl font-bold text-primary mb-4">Koleksi Produk Kami</h2>
                <p class="text-xl text-gray-700 max-w-2xl mx-auto">
                    Jelajahi berbagai pilihan furniture premium yang dirancang untuk menyempurnakan setiap sudut rumah Anda
                </p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Product Card 1 -->
                <div class="product-card relative bg-white rounded-2xl overflow-hidden shadow-lg hover-lift">
                    <img src="https://images.unsplash.com/photo-1493663284031-b7e3aefcae8e?w=600&h=400&fit=crop" 
                         alt="Sofa Modern" 
                         class="w-full h-64 object-cover">
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-primary mb-2">Sofa Premium</h3>
                        <p class="text-gray-600 mb-4">Kenyamanan maksimal dengan desain elegan untuk ruang tamu Anda</p>
                        <p class="text-2xl font-bold text-secondary">Mulai dari Rp 8.500.000</p>
                    </div>
                    <div class="product-overlay">
                        <a href="#contact" class="text-white font-semibold hover:text-accent transition-colors">
                            Konsultasi Sekarang →
                        </a>
                    </div>
                </div>
                
                <!-- Product Card 2 -->
                <div class="product-card relative bg-white rounded-2xl overflow-hidden shadow-lg hover-lift">
                    <img src="https://images.unsplash.com/photo-1617098900591-3f90928e8c54?w=600&h=400&fit=crop" 
                         alt="Meja Makan" 
                         class="w-full h-64 object-cover">
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-primary mb-2">Meja Makan</h3>
                        <p class="text-gray-600 mb-4">Tempat berkumpul keluarga dengan style contemporary yang mewah</p>
                        <p class="text-2xl font-bold text-secondary">Mulai dari Rp 6.000.000</p>
                    </div>
                    <div class="product-overlay">
                        <a href="#contact" class="text-white font-semibold hover:text-accent transition-colors">
                            Konsultasi Sekarang →
                        </a>
                    </div>
                </div>
                
                <!-- Product Card 3 -->
                <div class="product-card relative bg-white rounded-2xl overflow-hidden shadow-lg hover-lift">
                    <img src="https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?w=600&h=400&fit=crop" 
                         alt="Tempat Tidur" 
                         class="w-full h-64 object-cover">
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-primary mb-2">Tempat Tidur</h3>
                        <p class="text-gray-600 mb-4">Istirahat berkualitas dengan desain minimalis yang elegan</p>
                        <p class="text-2xl font-bold text-secondary">Mulai dari Rp 7.200.000</p>
                    </div>
                    <div class="product-overlay">
                        <a href="#contact" class="text-white font-semibold hover:text-accent transition-colors">
                            Konsultasi Sekarang →
                        </a>
                    </div>
                </div>
                
                <!-- Product Card 4 -->
                <div class="product-card relative bg-white rounded-2xl overflow-hidden shadow-lg hover-lift">
                    <img src="https://images.unsplash.com/photo-1611269154421-4e27233ac5c7?w=600&h=400&fit=crop" 
                         alt="Lemari Pakaian" 
                         class="w-full h-64 object-cover">
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-primary mb-2">Lemari Pakaian</h3>
                        <p class="text-gray-600 mb-4">Penyimpanan optimal dengan finishing premium dan desain modern</p>
                        <p class="text-2xl font-bold text-secondary">Mulai dari Rp 5.500.000</p>
                    </div>
                    <div class="product-overlay">
                        <a href="#contact" class="text-white font-semibold hover:text-accent transition-colors">
                            Konsultasi Sekarang →
                        </a>
                    </div>
                </div>
                
                <!-- Product Card 5 -->
                <div class="product-card relative bg-white rounded-2xl overflow-hidden shadow-lg hover-lift">
                    <img src="https://images.unsplash.com/photo-1524758631624-e2822e304c36?w=600&h=400&fit=crop" 
                         alt="Rak TV" 
                         class="w-full h-64 object-cover">
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-primary mb-2">Rak TV Minimalis</h3>
                        <p class="text-gray-600 mb-4">Solusi entertainment center yang stylish dan fungsional</p>
                        <p class="text-2xl font-bold text-secondary">Mulai dari Rp 3.800.000</p>
                    </div>
                    <div class="product-overlay">
                        <a href="#contact" class="text-white font-semibold hover:text-accent transition-colors">
                            Konsultasi Sekarang →
                        </a>
                    </div>
                </div>
                
                <!-- Product Card 6 -->
                <div class="product-card relative bg-white rounded-2xl overflow-hidden shadow-lg hover-lift">
                    <img src="https://images.unsplash.com/photo-1631679706909-1844bbd07221?w=600&h=400&fit=crop" 
                         alt="Meja Kerja" 
                         class="w-full h-64 object-cover">
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-primary mb-2">Meja Kerja</h3>
                        <p class="text-gray-600 mb-4">Produktivitas maksimal dengan workspace yang nyaman</p>
                        <p class="text-2xl font-bold text-secondary">Mulai dari Rp 4.200.000</p>
                    </div>
                    <div class="product-overlay">
                        <a href="#contact" class="text-white font-semibold hover:text-accent transition-colors">
                            Konsultasi Sekarang →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section id="gallery" class="py-24 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-5xl font-bold text-primary mb-4">Galeri Inspirasi</h2>
                <p class="text-xl text-gray-700 max-w-2xl mx-auto">
                    Lihat bagaimana furniture kami mengubah ruangan menjadi ruang yang indah dan nyaman
                </p>
            </div>
            
            <div class="grid md:grid-cols-4 gap-6">
                <div class="md:col-span-2 md:row-span-2 overflow-hidden rounded-2xl shadow-lg hover-lift">
                    <img src="https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=800&h=800&fit=crop" 
                         alt="Gallery 1" 
                         class="w-full h-full object-cover">
                </div>
                <div class="overflow-hidden rounded-2xl shadow-lg hover-lift">
                    <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=400&h=400&fit=crop" 
                         alt="Gallery 2" 
                         class="w-full h-64 object-cover">
                </div>
                <div class="overflow-hidden rounded-2xl shadow-lg hover-lift">
                    <img src="https://images.unsplash.com/photo-1540574163026-643ea20ade25?w=400&h=400&fit=crop" 
                         alt="Gallery 3" 
                         class="w-full h-64 object-cover">
                </div>
                <div class="overflow-hidden rounded-2xl shadow-lg hover-lift">
                    <img src="https://images.unsplash.com/photo-1567016432779-094069958ea5?w=400&h=400&fit=crop" 
                         alt="Gallery 4" 
                         class="w-full h-64 object-cover">
                </div>
                <div class="overflow-hidden rounded-2xl shadow-lg hover-lift">
                    <img src="https://images.unsplash.com/photo-1556912173-46c336c7fd55?w=400&h=400&fit=crop" 
                         alt="Gallery 5" 
                         class="w-full h-64 object-cover">
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-24 bg-primary text-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-5xl font-bold mb-4">Apa Kata Mereka</h2>
                <p class="text-xl text-white max-w-2xl mx-auto">
                    Kepuasan pelanggan adalah prioritas utama kami
                </p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white/10 backdrop-blur-lg p-8 rounded-2xl hover-lift">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-accent rounded-full flex items-center justify-center text-primary font-bold mr-3">
                            A
                        </div>
                        <div>
                            <h4 class="font-bold">Ahmad Wijaya</h4>
                            <p class="text-sm text-white">Jakarta</p>
                        </div>
                    </div>
                    <p class="text-white leading-relaxed">
                        "Kualitas furniture yang luar biasa! Sofa yang saya pesan sangat nyaman dan desainnya modern. Pelayanan juga sangat memuaskan."
                    </p>
                    <div class="flex text-accent mt-4">
                        ★★★★★
                    </div>
                </div>
                
                <div class="bg-white/10 backdrop-blur-lg p-8 rounded-2xl hover-lift">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-accent rounded-full flex items-center justify-center text-primary font-bold mr-3">
                            S
                        </div>
                        <div>
                            <h4 class="font-bold">Siti Nurhaliza</h4>
                            <p class="text-sm text-white">Bandung</p>
                        </div>
                    </div>
                    <p class="text-white leading-relaxed">
                        "Saya sangat puas dengan meja makan dari Farid Muebel. Materialnya berkualitas tinggi dan finishing-nya sangat rapi. Recommended!"
                    </p>
                    <div class="flex text-accent mt-4">
                        ★★★★★
                    </div>
                </div>
                
                <div class="bg-white/10 backdrop-blur-lg p-8 rounded-2xl hover-lift">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-accent rounded-full flex items-center justify-center text-primary font-bold mr-3">
                            B
                        </div>
                        <div>
                            <h4 class="font-bold">Budi Santoso</h4>
                            <p class="text-sm text-white">Surabaya</p>
                        </div>
                    </div>
                    <p class="text-white leading-relaxed">
                        "Tempat tidur yang saya beli sangat nyaman dan kokoh. Desainnya minimalis sesuai dengan keinginan saya. Terima kasih Farid Muebel!"
                    </p>
                    <div class="flex text-accent mt-4">
                        ★★★★★
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-24 bg-gradient-warm">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-2 gap-16 items-center">
                <div class="space-y-6">
                    <h2 class="text-5xl font-bold text-primary">Hubungi Kami</h2>
                    <p class="text-xl text-gray-700 leading-relaxed">
                        Siap mewujudkan rumah impian Anda? Tim kami siap membantu Anda memilih furniture terbaik untuk kebutuhan Anda.
                    </p>
                    
                    <div class="space-y-4 pt-4">
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-secondary rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-primary text-lg">Telepon</h3>
                                <p class="text-gray-700">+62 812-3456-7890</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-secondary rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-primary text-lg">Email</h3>
                                <p class="text-gray-700">info@faridmuebel.com</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-secondary rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-primary text-lg">Alamat</h3>
                                <p class="text-gray-700">Jl. Furniture Raya No. 123<br>Jakarta Selatan, 12345</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-secondary rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-primary text-lg">Jam Operasional</h3>
                                <p class="text-gray-700">Senin - Sabtu: 09:00 - 18:00<br>Minggu: 10:00 - 16:00</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white p-8 rounded-2xl shadow-2xl">
                    <h3 class="text-2xl font-bold text-primary mb-6">Kirim Pesan</h3>
                    <form class="space-y-4">
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Nama Lengkap</label>
                            <input type="text" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-secondary focus:outline-none transition-colors" placeholder="Masukkan nama Anda">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Email</label>
                            <input type="email" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-secondary focus:outline-none transition-colors" placeholder="nama@email.com">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">No. Telepon</label>
                            <input type="tel" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-secondary focus:outline-none transition-colors" placeholder="+62 812-xxxx-xxxx">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Pesan</label>
                            <textarea rows="4" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-secondary focus:outline-none transition-colors resize-none" placeholder="Ceritakan kebutuhan furniture Anda..."></textarea>
                        </div>
                        <button type="submit" class="w-full btn-primary text-center">
                            Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-primary text-white py-12">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="w-10 h-10 bg-accent rounded-lg flex items-center justify-center">
                            <span class="text-primary font-bold">FM</span>
                        </div>
                        <h3 class="text-xl font-bold">Farid Muebel</h3>
                    </div>
                    <p class="text-gray-300 leading-relaxed">
                        Furniture berkualitas premium untuk rumah impian Anda.
                    </p>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4">Menu</h4>
                    <ul class="space-y-2">
                        <li><a href="#home" class="text-gray-300 hover:text-accent transition-colors">Home</a></li>
                        <li><a href="#about" class="text-gray-300 hover:text-accent transition-colors">Tentang</a></li>
                        <li><a href="#products" class="text-gray-300 hover:text-accent transition-colors">Produk</a></li>
                        <li><a href="#gallery" class="text-gray-300 hover:text-accent transition-colors">Galeri</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4">Produk</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-300 hover:text-accent transition-colors">Sofa</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-accent transition-colors">Meja Makan</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-accent transition-colors">Tempat Tidur</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-accent transition-colors">Lemari</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4">Ikuti Kami</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center hover:bg-accent transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                        </a>
                        <a href="#" class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center hover:bg-accent transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                            </svg>
                        </a>
                        <a href="#" class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center hover:bg-accent transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-white/20 pt-8 text-center text-gray-300">
                <p>&copy; 2026 Farid Muebel. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
        
        // Navbar scroll effect
        const navbar = document.getElementById('navbar');
        
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('navbar-scrolled');
            } else {
                navbar.classList.remove('navbar-scrolled');
            }
        });
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                    // Close mobile menu if open
                    mobileMenu.classList.add('hidden');
                }
            });
        });
        
        // Form submission (you can connect this to your backend)
        const form = document.querySelector('form');
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            alert('Terima kasih! Pesan Anda telah terkirim. Kami akan segera menghubungi Anda.');
            form.reset();
        });
    </script>
</body>
</html>