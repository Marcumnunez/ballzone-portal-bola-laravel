<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @php
        // Mengambil data SEO dari database
        $seo = \App\Models\SettingSeo::first();
    @endphp

    <title>{{ $seo->meta_title ?? 'RetroThrift | Vintage & Branded Goods' }}</title>
    <meta name="description" content="{{ $seo->meta_description ?? 'Koleksi pakaian vintage original terbaik.' }}">
    <meta name="keywords" content="{{ $seo->keywords ?? 'thrift, vintage, retro, second brand' }}">

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; scroll-behavior: smooth; }
        .glass-nav { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); }
        .hero-thrift { background: linear-gradient(135deg, #111827 0%, #1f2937 100%); }
        .card-thrift:hover { transform: translateY(-10px); box-shadow: 0 20px 25px -5px rgb(220 38 38 / 0.1); }
        .swiper-button-next, .swiper-button-prev { color: #dc2626 !important; }
        .swiper-pagination-bullet-active { background: #dc2626 !important; }
    </style>
</head>
<body class="bg-[#fcfcfc] text-[#111827]">

    {{-- NAVBAR --}}
    <nav class="glass-nav sticky top-0 z-50 border-b border-gray-100 p-4">
        <div class="container mx-auto flex justify-between items-center px-4 lg:px-20">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-red-600 rounded flex items-center justify-center font-bold text-white shadow-lg">R</div>
                <h1 class="text-xl font-black tracking-tighter uppercase">Retro<span class="text-red-600">Thrift.</span></h1>
            </div>
            
            {{-- FITUR PENCARIAN --}}
            <div class="hidden lg:flex flex-1 justify-center px-10">
                <form action="/" method="GET" class="relative w-full max-w-md">
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Cari koleksi vintage..." 
                           class="w-full bg-gray-100 border-none rounded-xl px-5 py-2 text-sm focus:ring-2 focus:ring-red-500 outline-none transition-all">
                    <button type="submit" class="absolute right-3 top-2 text-gray-400 hover:text-red-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </button>
                </form>
            </div>

            <div class="flex items-center space-x-8 text-sm font-bold">
                <a href="/" class="{{ !request('category') ? 'text-red-600' : 'hover:text-red-600' }} transition">Home</a>
                <div class="relative group">
                    <button class="flex items-center gap-1 hover:text-red-600 outline-none transition">
                        Kategori
                        <svg class="w-4 h-4 transition-transform group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div class="absolute right-0 mt-2 w-48 bg-white border border-gray-100 rounded-xl shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50 overflow-hidden">
                        <div class="py-1">
                            @foreach($categories as $cat)
                                <a href="/?category={{ $cat->slug }}" class="block px-6 py-3 text-xs hover:bg-red-50 hover:text-red-600 border-b border-gray-50 last:border-0 italic font-bold">
                                    {{ $cat->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
                {{-- Tombol Admin disembunyikan sesuai request, akses via /admin --}}
            </div>
        </div>
    </nav>

    {{-- HEADER --}}
    <header class="hero-thrift py-20 px-4 text-center">
        <div class="container mx-auto">
            <span class="inline-block bg-red-600 text-white text-[10px] font-black px-4 py-1 rounded-full uppercase tracking-widest mb-4">Original Drop</span>
            <h2 class="text-5xl lg:text-7xl font-black text-white mb-6 tracking-tighter leading-none italic">
                VINTAGE <span class="text-red-600">90s</span> COLLECTION
            </h2>
            <p class="text-gray-400 max-w-xl mx-auto text-lg italic">
                Kurasi pakaian branded original pilihan <strong>Rivaldy</strong>. Hot items setiap bulan.
            </p>
        </div>
    </header>

    {{-- SLIDER BANNER --}}
    @if($banners->count() > 0 && !request('search') && !request('category'))
    <section class="container mx-auto px-4 lg:px-20 -mt-10">
        <div class="relative rounded-3xl shadow-2xl h-[450px] overflow-hidden">
            <div class="swiper mySwiper h-full">
                <div class="swiper-wrapper">
                    @foreach($banners as $banner)
                    <div class="swiper-slide">
                        <img src="{{ asset('storage/' . $banner->image) }}" class="w-full h-full object-cover" alt="{{ $banner->title }}">
                        <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent flex flex-col justify-end p-10">
                            <h2 class="text-white text-4xl font-black italic uppercase tracking-tighter mb-4">{{ $banner->title }}</h2>
                            @if($banner->link)
                                <a href="{{ $banner->link }}" class="bg-red-600 text-white px-6 py-3 rounded font-black uppercase text-xs w-fit hover:bg-white hover:text-red-600 transition">Cek Katalog</a>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </section>
    @endif

    {{-- ARTIKEL / PRODUK --}}
    <main class="container mx-auto py-20 px-4 lg:px-20">
        <div class="flex items-center gap-4 mb-12">
            <h3 class="text-3xl font-black uppercase tracking-tighter italic">
                @if(request('search')) Hasil Cari: <span class="text-red-600">"{{ request('search') }}"</span>
                @elseif(request('category')) Kategori: <span class="text-red-600">{{ $posts->first()->category->name ?? '' }}</span>
                @else 🔥 Hot Articles
                @endif
            </h3>
            <div class="h-1 flex-1 bg-gray-100"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            @forelse($posts as $post)
            <article class="card-thrift group bg-white border-2 border-gray-50 rounded-2xl overflow-hidden transition-all duration-300">
                <div class="relative h-64 overflow-hidden">
                    <div class="absolute top-4 left-4 z-10 bg-red-600 text-white text-[9px] font-black px-3 py-1 uppercase rounded-sm">
                        {{ $post->category->name ?? 'Vintage' }}
                    </div>
                    @if($post->image)
                        <img src="{{ asset('storage/' . $post->image) }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" alt="{{ $post->title }}">
                    @endif
                </div>
                <div class="p-6">
                    <h4 class="text-xl font-black mb-3 leading-tight uppercase italic group-hover:text-red-600">
                        <a href="{{ route('post.show', $post->slug) }}">{{ $post->title }}</a>
                    </h4>
                    <p class="text-gray-500 text-sm mb-6 line-clamp-2 italic font-medium">
                        {{ Str::limit(strip_tags($post->content), 100) }}
                    </p>
                    <a href="{{ route('post.show', $post->slug) }}" class="text-xs font-black uppercase tracking-widest border-b-2 border-red-600 pb-1 hover:text-red-600 transition-all">Baca Detail</a>
                </div>
            </article>
            @empty
                <div class="col-span-full py-20 text-center italic text-gray-400">Barang tidak ditemukan, Beb.</div>
            @endforelse
        </div>
    </main>

    {{-- FOOTER --}}
    <footer class="bg-black text-white py-20">
        <div class="container mx-auto px-4 text-center">
            <h3 class="text-3xl font-black tracking-[0.3em] uppercase mb-4">Retro<span class="text-red-600">Thrift.</span></h3>
            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-10">&copy; 2026 Rivaldy Project | Authentic Vintage Goods</p>
            <div class="flex justify-center gap-6">
                <div class="w-10 h-10 rounded-full border border-gray-800 flex items-center justify-center hover:bg-red-600 transition cursor-pointer italic font-black text-[10px]">IG</div>
                <div class="w-10 h-10 rounded-full border border-gray-800 flex items-center justify-center hover:bg-red-600 transition cursor-pointer italic font-black text-[10px]">TK</div>
                <div class="w-10 h-10 rounded-full border border-gray-800 flex items-center justify-center hover:bg-red-600 transition cursor-pointer italic font-black text-[10px]">WA</div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        var swiper = new Swiper(".mySwiper", {
            loop: true,
            autoplay: { delay: 4000, disableOnInteraction: false },
            pagination: { el: ".swiper-pagination", clickable: true },
        });
    </script>
</body>
</html>