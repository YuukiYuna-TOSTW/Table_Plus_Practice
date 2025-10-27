<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
    @foreach ($blogs as $blog)
    <article class="bg-white rounded-xl border border-gray-200 overflow-hidden blog-card">
        <div class="h-48 bg-gradient-to-r from-{{ $blog->color }}-400 to-{{ $blog->color }}-600 relative">
            <div class="absolute top-4 left-4">
                <span class="bg-{{ $blog->color }}-500 text-white px-3 py-1 rounded-full text-xs font-medium tag">{{ $blog->category }}</span>
            </div>
            <div class="absolute bottom-4 left-4">
                <span class="bg-white bg-opacity-20 backdrop-blur-sm text-white px-3 py-1 rounded-full text-xs font-medium">{{ $blog->reading_time }} menit membaca</span>
            </div>
        </div>
        <div class="p-6">
            <div class="flex items-center text-sm text-gray-500 mb-3">
                <span><i class="far fa-calendar mr-1"></i> {{ \Carbon\Carbon::parse($blog->published_at)->format('d M Y') }}</span>
                <span class="mx-2">•</span>
                <span><i class="far fa-user mr-1"></i> {{ $blog->author }}</span>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-3">{{ $blog->title }}</h3>
            <p class="text-gray-600 mb-4">{{ Str::limit($blog->content, 120) }}</p>
            <div class="flex justify-between items-center">
                <a href="#" class="text-blue-600 font-medium hover:text-blue-800 transition-colors flex items-center">
                    Baca Selengkapnya <i class="fas fa-arrow-right ml-1 text-sm"></i>
                </a>
                <div class="flex items-center text-gray-500">
                    <i class="far fa-comment mr-1"></i>
                    <span class="text-sm">{{ $blog->comments_count }}</span>
                </div>
            </div>
        </div>
    </article>
    @endforeach
</div>
