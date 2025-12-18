@extends('layouts.app')

@section('title', 'Galeri - E-Sport SMAKENSA')

@section('meta')
    <meta name="description"
        content="Galeri dokumentasi tim e-sport SMAKENSA. Foto-foto turnamen, latihan, dan momen spesial tim Mobile Legends, Free Fire, dan PUBG Mobile.">
@endsection

@section('content')
    <section class="py-16 md:py-24">
        <div class="container mx-auto px-4">
            <!-- Header -->
            <div class="text-center mb-12 md:mb-16">
                <h1 class="font-heading text-4xl md:text-5xl font-bold uppercase tracking-tight mb-4">
                    GALERI <span class="text-primary">KAMI</span>
                </h1>
                <p class="text-muted-foreground max-w-2xl mx-auto">
                    Dokumentasi momen-momen spesial, pertandingan, dan kegiatan tim e-sport SMAKENSA.
                </p>
                <div class="esport-divider w-32 mx-auto mt-6"></div>
            </div>

            <!-- Filter -->
            <div class="flex flex-wrap justify-center gap-2 md:gap-4 mb-8">
                <button data-filter="all"
                    class="filter-btn active px-4 py-2 rounded-lg bg-primary text-primary-foreground font-medium text-sm transition-all duration-300">
                    Semua
                </button>
                <button data-filter="tournament"
                    class="filter-btn px-4 py-2 rounded-lg bg-secondary text-muted-foreground font-medium text-sm hover:bg-secondary/80 transition-all duration-300">
                    <i data-lucide="trophy" class="h-4 w-4 inline mr-2"></i> Turnamen
                </button>
                <button data-filter="training"
                    class="filter-btn px-4 py-2 rounded-lg bg-secondary text-muted-foreground font-medium text-sm hover:bg-secondary/80 transition-all duration-300">
                    <i data-lucide="users" class="h-4 w-4 inline mr-2"></i> Latihan
                </button>
                <button data-filter="mobile-legends"
                    class="filter-btn px-4 py-2 rounded-lg bg-secondary text-muted-foreground font-medium text-sm hover:bg-secondary/80 transition-all duration-300">
                    <i data-lucide="smartphone" class="h-4 w-4 inline mr-2"></i> Mobile Legends
                </button>
                <button data-filter="free-fire"
                    class="filter-btn px-4 py-2 rounded-lg bg-secondary text-muted-foreground font-medium text-sm hover:bg-secondary/80 transition-all duration-300">
                    <i data-lucide="zap" class="h-4 w-4 inline mr-2"></i> Free Fire
                </button>
                <button data-filter="pubg-mobile"
                    class="filter-btn px-4 py-2 rounded-lg bg-secondary text-muted-foreground font-medium text-sm hover:bg-secondary/80 transition-all duration-300">
                    <i data-lucide="target" class="h-4 w-4 inline mr-2"></i> PUBG Mobile
                </button>
            </div>

            <!-- Gallery Grid -->
            <div class="gallery-grid grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6 mb-12">
                @php
                    // Data galeri (sementara hardcoded, nanti bisa dari database)
                    $galleryItems = [
                        [
                            'id' => 1,
                            'image' =>
                                'https://images.unsplash.com/photo-1542751371-adc38448a05e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                            'title' => 'Final ENSALYMPICS 2024',
                            'description' => 'Tim Mobile Legends saat final melawan SMAN 1 Surabaya',
                            'category' => ['tournament', 'mobile-legends'],
                            'date' => '2024-03-15',
                            'location' => 'Surabaya',
                        ],
                        [
                            'id' => 2,
                            'image' =>
                                'https://images.unsplash.com/photo-1579373903781-fd5c0c30c4cd?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                            'title' => 'Latihan Rutin Tim',
                            'description' => 'Sesi strategi dan latihan mingguan tim Free Fire',
                            'category' => ['training', 'free-fire'],
                            'date' => '2024-03-10',
                            'location' => 'Lab Komputer SMAKENSA',
                        ],
                        [
                            'id' => 3,
                            'image' =>
                                'https://images.unsplash.com/photo-1550745165-9bc0b252726f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                            'title' => 'PUBG Mobile Tournament',
                            'description' => 'Penampilan tim saat turnamen PUBG Mobile regional',
                            'category' => ['tournament', 'pubg-mobile'],
                            'date' => '2024-02-28',
                            'location' => 'Malang',
                        ],
                        [
                            'id' => 4,
                            'image' =>
                                'https://images.unsplash.com/photo-1542751371-adc38448a05e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=70',
                            'title' => 'Victory Celebration',
                            'description' => 'Perayaan kemenangan juara 1 Mobile Legends',
                            'category' => ['tournament', 'mobile-legends'],
                            'date' => '2024-01-20',
                            'location' => 'Surabaya',
                        ],
                        [
                            'id' => 5,
                            'image' =>
                                'https://images.unsplash.com/photo-1579373903781-fd5c0c30c4cd?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=70',
                            'title' => 'Team Building Session',
                            'description' => 'Sesi team building untuk meningkatkan koordinasi',
                            'category' => ['training', 'free-fire'],
                            'date' => '2024-01-15',
                            'location' => 'SMAKENSA',
                        ],
                        [
                            'id' => 6,
                            'image' =>
                                'https://images.unsplash.com/photo-1550745165-9bc0b252726f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=70',
                            'title' => 'PUBG Squad Practice',
                            'description' => 'Latihan intensif untuk persiapan turnamen nasional',
                            'category' => ['training', 'pubg-mobile'],
                            'date' => '2024-01-10',
                            'location' => 'Lab E-Sport',
                        ],
                        [
                            'id' => 7,
                            'image' =>
                                'https://images.unsplash.com/photo-1542751371-adc38448a05e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=60',
                            'title' => 'Award Ceremony 2023',
                            'description' => 'Upacara pemberian penghargaan untuk tim e-sport',
                            'category' => ['tournament'],
                            'date' => '2023-12-20',
                            'location' => 'Auditorium SMAKENSA',
                        ],
                        [
                            'id' => 8,
                            'image' =>
                                'https://images.unsplash.com/photo-1579373903781-fd5c0c30c4cd?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=60',
                            'title' => 'Coaching Session',
                            'description' => 'Sesi coaching dengan pelatih profesional',
                            'category' => ['training', 'mobile-legends'],
                            'date' => '2023-11-05',
                            'location' => 'Ruang Multimedia',
                        ],
                        [
                            'id' => 9,
                            'image' =>
                                'https://images.unsplash.com/photo-1550745165-9bc0b252726f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=60',
                            'title' => 'PUBG Mobile Finals',
                            'description' => 'Momen seru saat final match turnamen PUBG',
                            'category' => ['tournament', 'pubg-mobile'],
                            'date' => '2023-10-28',
                            'location' => 'Jakarta',
                        ],
                        [
                            'id' => 10,
                            'image' =>
                                'https://images.unsplash.com/photo-1542751371-adc38448a05e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=50',
                            'title' => 'Tournament Preparation 2023',
                            'description' => 'Persiapan sebelum turnamen besar',
                            'category' => ['tournament'],
                            'date' => '2023-09-15',
                            'location' => 'SMAKENSA',
                        ],
                        [
                            'id' => 11,
                            'image' =>
                                'https://images.unsplash.com/photo-1579373903781-fd5c0c30c4cd?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=50',
                            'title' => 'Mobile Legends Training Camp',
                            'description' => 'Kemah latihan intensif tim Mobile Legends',
                            'category' => ['training', 'mobile-legends'],
                            'date' => '2023-08-20',
                            'location' => 'Batu',
                        ],
                        [
                            'id' => 12,
                            'image' =>
                                'https://images.unsplash.com/photo-1550745165-9bc0b252726f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=50',
                            'title' => 'Free Fire Championship',
                            'description' => 'Kejuaraan Free Fire antar sekolah',
                            'category' => ['tournament', 'free-fire'],
                            'date' => '2023-07-10',
                            'location' => 'Surabaya',
                        ],
                    ];

                    // Konfigurasi pagination
                    $currentPage = request()->get('page', 1);
                    $perPage = 9; // 9 item per halaman
                    $totalItems = count($galleryItems);
                    $totalPages = ceil($totalItems / $perPage);
                    $currentPage = min(max(1, $currentPage), $totalPages);

                    // Hitung item yang akan ditampilkan
                    $startIndex = ($currentPage - 1) * $perPage;
                    $itemsToShow = array_slice($galleryItems, $startIndex, $perPage);
                @endphp

                @foreach ($itemsToShow as $item)
                    <div class="gallery-item group sharp-card bg-card border border-border overflow-hidden transition-all duration-300 hover:border-primary/50 hover:esport-glow"
                        data-category="{{ implode(' ', $item['category']) }}">
                        <!-- Image -->
                        <div class="relative overflow-hidden aspect-video">
                            <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            </div>

                            <!-- Category Badges -->
                            <div class="absolute top-3 right-3 flex flex-wrap gap-1 justify-end">
                                @foreach ($item['category'] as $cat)
                                    @php
                                        $categoryLabels = [
                                            'tournament' => 'Turnamen',
                                            'training' => 'Latihan',
                                            'mobile-legends' => 'ML',
                                            'free-fire' => 'FF',
                                            'pubg-mobile' => 'PUBG',
                                        ];
                                    @endphp
                                    <span
                                        class="px-2 py-1 text-xs rounded-full bg-primary/90 text-primary-foreground font-medium">
                                        {{ $categoryLabels[$cat] ?? $cat }}
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-4">
                            <h3 class="font-heading text-lg font-bold uppercase tracking-wide mb-2">
                                {{ $item['title'] }}
                            </h3>
                            <p class="text-sm text-muted-foreground mb-3">
                                {{ $item['description'] }}
                            </p>

                            <!-- Metadata -->
                            <div class="flex items-center justify-between text-xs text-muted-foreground">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="calendar" class="h-3 w-3"></i>
                                    <span>{{ date('d M Y', strtotime($item['date'])) }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i data-lucide="map-pin" class="h-3 w-3"></i>
                                    <span>{{ $item['location'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Empty State -->
            <div id="empty-state" class="hidden text-center py-12">
                <div class="text-5xl mb-4">🎮</div>
                <h3 class="font-heading text-xl font-bold mb-2">Tidak ada gambar ditemukan</h3>
                <p class="text-muted-foreground max-w-md mx-auto">
                    Coba pilih kategori lain atau lihat semua gambar kami.
                </p>
            </div>

            <!-- Pagination -->
            @if ($totalPages > 1)
                <div class="flex justify-center">
                    <nav class="flex items-center gap-1">
                        <!-- Previous Button -->
                        <a href="{{ request()->fullUrlWithQuery(['page' => max(1, $currentPage - 1)]) }}"
                            class="px-3 py-2 rounded-lg bg-secondary text-muted-foreground hover:bg-secondary/80 transition-all duration-300 {{ $currentPage == 1 ? 'opacity-50 cursor-not-allowed' : '' }}">
                            <i data-lucide="chevron-left" class="h-4 w-4"></i>
                        </a>

                        <!-- Page Numbers -->
                        @php
                            // Tentukan rentang halaman yang akan ditampilkan
                            $startPage = max(1, $currentPage - 2);
                            $endPage = min($totalPages, $currentPage + 2);

                            // Jika halaman awal lebih dari 1, tampilkan "..." di awal
                            if ($startPage > 1) {
                                echo '<a href="' .
                                    request()->fullUrlWithQuery(['page' => 1]) .
                                    '" class="px-3 py-2 rounded-lg bg-secondary text-muted-foreground hover:bg-secondary/80 transition-all duration-300">1</a>';
                                if ($startPage > 2) {
                                    echo '<span class="px-3 py-2 text-muted-foreground">...</span>';
                                }
                            }

                            // Tampilkan halaman dalam rentang
                            for ($i = $startPage; $i <= $endPage; $i++) {
                                if ($i == $currentPage) {
                                    echo '<span class="px-3 py-2 rounded-lg bg-primary text-primary-foreground font-medium">' .
                                        $i .
                                        '</span>';
                                } else {
                                    echo '<a href="' .
                                        request()->fullUrlWithQuery(['page' => $i]) .
                                        '" class="px-3 py-2 rounded-lg bg-secondary text-muted-foreground hover:bg-secondary/80 transition-all duration-300">' .
                                        $i .
                                        '</a>';
                                }
                            }

                            // Jika halaman akhir kurang dari total halaman, tampilkan "..." di akhir
                            if ($endPage < $totalPages) {
                                if ($endPage < $totalPages - 1) {
                                    echo '<span class="px-3 py-2 text-muted-foreground">...</span>';
                                }
                                echo '<a href="' .
                                    request()->fullUrlWithQuery(['page' => $totalPages]) .
                                    '" class="px-3 py-2 rounded-lg bg-secondary text-muted-foreground hover:bg-secondary/80 transition-all duration-300">' .
                                    $totalPages .
                                    '</a>';
                            }
                        @endphp

                        <!-- Next Button -->
                        <a href="{{ request()->fullUrlWithQuery(['page' => min($totalPages, $currentPage + 1)]) }}"
                            class="px-3 py-2 rounded-lg bg-secondary text-muted-foreground hover:bg-secondary/80 transition-all duration-300 {{ $currentPage == $totalPages ? 'opacity-50 cursor-not-allowed' : '' }}">
                            <i data-lucide="chevron-right" class="h-4 w-4"></i>
                        </a>
                    </nav>
                </div>
            @endif
        </div>
    </section>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Filter functionality
                const filterButtons = document.querySelectorAll('.filter-btn');
                const galleryItems = document.querySelectorAll('.gallery-item');
                const emptyState = document.getElementById('empty-state');

                filterButtons.forEach(button => {
                    button.addEventListener('click', function() {
                        // Update active button
                        filterButtons.forEach(btn => {
                            btn.classList.remove('active', 'bg-primary',
                                'text-primary-foreground');
                            btn.classList.add('bg-secondary', 'text-muted-foreground');
                        });
                        this.classList.add('active', 'bg-primary', 'text-primary-foreground');
                        this.classList.remove('bg-secondary', 'text-muted-foreground');

                        const filterValue = this.dataset.filter;

                        // Filter items
                        let visibleItems = 0;
                        galleryItems.forEach(item => {
                            if (filterValue === 'all' || item.dataset.category.includes(
                                    filterValue)) {
                                item.style.display = 'block';
                                item.classList.remove('hidden');
                                visibleItems++;
                            } else {
                                item.style.display = 'none';
                                item.classList.add('hidden');
                            }
                        });

                        // Show/hide empty state
                        if (visibleItems === 0) {
                            emptyState.classList.remove('hidden');
                        } else {
                            emptyState.classList.add('hidden');
                        }
                    });
                });
            });
        </script>
    @endpush
@endsection

@push('styles')
    <style>
        .gallery-item {
            animation: fadeInUp 0.5s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .gallery-item:nth-child(1) {
            animation-delay: 0.1s;
        }

        .gallery-item:nth-child(2) {
            animation-delay: 0.2s;
        }

        .gallery-item:nth-child(3) {
            animation-delay: 0.3s;
        }

        .gallery-item:nth-child(4) {
            animation-delay: 0.4s;
        }

        .gallery-item:nth-child(5) {
            animation-delay: 0.5s;
        }

        .gallery-item:nth-child(6) {
            animation-delay: 0.6s;
        }

        .gallery-item:nth-child(7) {
            animation-delay: 0.7s;
        }

        .gallery-item:nth-child(8) {
            animation-delay: 0.8s;
        }

        .gallery-item:nth-child(9) {
            animation-delay: 0.9s;
        }

        /* Pagination styling */
        .pagination-link {
            transition: all 0.3s ease;
        }

        .pagination-link:hover {
            transform: translateY(-2px);
        }
    </style>
@endpush
