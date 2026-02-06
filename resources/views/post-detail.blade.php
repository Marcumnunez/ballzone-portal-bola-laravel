<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->meta_title ?? $post->title }} | TabithaSphere</title>
    <meta name="description" content="{{ $post->meta_description }}">
    <meta name="keywords" content="{{ $post->meta_keywords }}">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#FDFDFC] text-[#1b1b18]">

    <nav class="bg-white/80 backdrop-blur-md border-b border-gray-100 p-4 sticky top-0 z-50">
        <div class="container mx-auto px-4 lg:px-20">
            <a href="/" class="text-orange-600 font-bold flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Beranda
            </a>
        </div>
    </nav>

    <main class="container mx-auto py-12 px-4 lg:px-20">
        <article class="max-w-4xl mx-auto">
            <header class="mb-8">
                <span class="px-3 py-1 bg-orange-50 text-orange-600 text-xs font-bold uppercase rounded-full">
                    {{ $post->category->name ?? 'General' }}
                </span>
                <h1 class="text-4xl lg:text-5xl font-extrabold mt-4 mb-6 leading-tight">
                    {{ $post->title }}
                </h1>
                <div class="flex items-center text-gray-400 text-sm gap-4">
                    <span>Oleh: Tabitha Martha Agustine Panjaitan, S.Kom.</span>
                    <span>•</span>
                    <span>{{ $post->published_at ? \Carbon\Carbon::parse($post->published_at)->format('d M Y') : $post->created_at->format('d M Y') }}</span>
                </div>
            </header>

            @if($post->image)
                <div class="rounded-3xl overflow-hidden mb-10 shadow-lg">
                    <img src="{{ asset('storage/' . $post->image) }}" class="w-full h-auto" alt="{{ $post->title }}">
                </div>
            @endif

            <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                {!! $post->content !!}
            </div>
        </article>
    </main>

    <footer class="bg-black text-white py-10 mt-20">
        <div class="container mx-auto text-center px-4">
            <p class="text-sm text-gray-500">
                &copy; 2026 Tabitha Martha Agustine Panjaitan, S.Kom. | UAS Pengembangan Web
            </p>
        </div>
    </footer>

</body>
</html>