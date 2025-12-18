@extends('layouts.app')

@section('title', 'Event - E-Sport SMAKENSA')

@section('content')
    <section class="py-16 md:py-24">
        <div class="container mx-auto px-4">
            <!-- Header -->
            <div class="text-center mb-12">
                <h1 class="font-heading text-4xl md:text-5xl font-bold uppercase tracking-tight mb-4">
                    EVENT & <span class="text-primary">TURNAMEN</span>
                </h1>
                <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                    Jadwal lengkap kegiatan SMKN 1 Bondowoso. Dari latihan rutin hingga turnamen besar.
                </p>
                <div class="esport-divider w-32 mx-auto mt-6"></div>
            </div>

            <!-- Filter -->
            @include('components.event.filter', [
                'selectedType' => request('type', 'all'),
                'selectedGame' => request('game', 'all'),
            ])

            @php
                // Data dummy events - PERBAIKAN: Tambahkan lebih banyak variasi
                $events = [
                    [
                        'id' => 1,
                        'type' => 'turnamen',
                        'status' => 'ONGOING',
                        'name' => 'MADNATION Championship 2024',
                        'game' => 'ml',
                        'description' => 'Turnamen tingkat nasional dengan total hadiah 50 juta rupiah',
                        'date' => '2024-12-15',
                        'time' => '13:00 - 17:00 WIB',
                        'location' => 'Online Tournament',
                    ],
                    [
                        'id' => 2,
                        'type' => 'latihan',
                        'status' => 'ONGOING',
                        'name' => 'Latihan Tim Mobile Legends',
                        'game' => 'ml',
                        'description' => 'Latihan intensif persiapan turnamen regional',
                        'date' => '2024-12-15',
                        'time' => '19:00 - 21:00 WIB',
                        'location' => 'Laboratorium Komputer 3',
                    ],
                    [
                        'id' => 3,
                        'type' => 'scrim',
                        'status' => 'ONGOING',
                        'name' => 'Scrim Team Elite vs Titans',
                        'game' => 'ml',
                        'description' => 'Pertandingan latihan antar tim sekolah',
                        'date' => '2024-12-15',
                        'time' => '20:00 - 22:00 WIB',
                        'location' => 'Online',
                    ],
                    [
                        'id' => 4,
                        'type' => 'turnamen',
                        'status' => 'UPCOMING',
                        'name' => 'MLBB Interclass 2024',
                        'game' => 'ml',
                        'description' => 'Turnamen antar kelas dengan partisipasi 32 tim',
                        'date' => '2024-12-20',
                        'time' => '08:00 - 16:00 WIB',
                        'location' => 'Aula Sekolah',
                    ],
                    [
                        'id' => 5,
                        'type' => 'latihan',
                        'status' => 'UPCOMING',
                        'name' => 'Latihan Dasar Free Fire',
                        'game' => 'ff',
                        'description' => 'Latihan untuk pemain baru Free Fire',
                        'date' => '2024-12-18',
                        'time' => '14:00 - 16:00 WIB',
                        'location' => 'Laboratorium Komputer 2',
                    ],
                    [
                        'id' => 6,
                        'type' => 'scrim',
                        'status' => 'UPCOMING',
                        'name' => 'Scrim Pra-Pertandingan',
                        'game' => 'ff',
                        'description' => 'Latihan persiapan turnamen akhir tahun',
                        'date' => '2024-12-19',
                        'time' => '15:00 - 17:00 WIB',
                        'location' => 'Online',
                    ],
                    [
                        'id' => 7,
                        'type' => 'turnamen',
                        'status' => 'FINISHED',
                        'name' => 'Free Fire School Championship',
                        'game' => 'ff',
                        'description' => 'Turnamen sekolah tingkat kabupaten',
                        'date' => '2024-11-30',
                        'time' => '09:00 - 18:00 WIB',
                        'location' => 'Sekolah',
                    ],
                    [
                        'id' => 8,
                        'type' => 'latihan',
                        'status' => 'FINISHED',
                        'name' => 'Latihan Strategi MLBB',
                        'game' => 'ml',
                        'description' => 'Latihan pengembangan strategi tim',
                        'date' => '2024-11-25',
                        'time' => '16:00 - 18:00 WIB',
                        'location' => 'Laboratorium Komputer 3',
                    ],
                    [
                        'id' => 9,
                        'type' => 'scrim',
                        'status' => 'FINISHED',
                        'name' => 'Scrim Evaluasi',
                        'game' => 'ml',
                        'description' => 'Scrim untuk evaluasi performa tim',
                        'date' => '2024-11-28',
                        'time' => '19:00 - 21:00 WIB',
                        'location' => 'Online',
                    ],
                ];

                // Helper functions
                $typeLabel = function ($type) {
                    $labels = [
                        'latihan' => 'Latihan',
                        'scrim' => 'Scrim',
                        'turnamen' => 'Turnamen',
                    ];
                    return $labels[$type] ?? ucfirst($type);
                };

                $typeColor = function ($type) {
                    $colors = [
                        'latihan' => 'bg-blue-500/20 text-blue-400',
                        'scrim' => 'bg-purple-500/20 text-purple-400',
                        'turnamen' => 'bg-amber-500/20 text-amber-400',
                    ];
                    return $colors[$type] ?? 'bg-gray-500/20 text-gray-400';
                };

                $statusColor = function ($status) {
                    $colors = [
                        'ONGOING' => 'bg-green-500/20 text-green-400',
                        'UPCOMING' => 'bg-zinc-500/20 text-zinc-400',
                        'FINISHED' => 'bg-gray-500/20 text-gray-400',
                    ];
                    return $colors[$status] ?? 'bg-gray-500/20 text-gray-400';
                };

                $gameBg = function ($game) {
                    $games = [
                        'ml' => '#EAF3FF',
                        'ff' => '#FFF1E6',
                    ];
                    return $games[$game] ?? '#F3F4F6';
                };

                $gameName = function ($game) {
                    $games = [
                        'ml' => 'Mobile Legends',
                        'ff' => 'Free Fire',
                    ];
                    return $games[$game] ?? $game;
                };

                $gameIcon = function ($game) {
                    $icons = [
                        'ml' => 'mobile-legends.svg',
                        'ff' => 'free-fire.svg',
                    ];
                    return $icons[$game] ?? 'games.svg';
                };

                // Dapatkan parameter filter
                $requestType = request('type', 'all');
                $requestGame = request('game', 'all');

                // Filter events - LOGIKA YANG DIPERBAIKI
                $filteredEvents = collect($events);

                // Filter berdasarkan type
                if ($requestType !== 'all') {
                    $filteredEvents = $filteredEvents->filter(function ($event) use ($requestType) {
                        return $event['type'] === $requestType;
                    });
                }

                // Filter berdasarkan game
                if ($requestGame !== 'all') {
                    $filteredEvents = $filteredEvents->filter(function ($event) use ($requestGame) {
                        return $event['game'] === $requestGame;
                    });
                }

                // Konversi ke array
                $filteredEvents = $filteredEvents->values()->all();
            @endphp

            <!-- Events by Status -->
            @foreach (['ONGOING', 'UPCOMING', 'FINISHED'] as $status)
                @php
                    // Filter berdasarkan status
                    $eventsInGroup = array_filter($filteredEvents, function ($event) use ($status) {
                        return $event['status'] === $status;
                    });

                    $statusTitle = [
                        'ONGOING' => 'Sedang Berlangsung',
                        'UPCOMING' => 'Akan Datang',
                        'FINISHED' => 'Selesai',
                    ][$status];
                @endphp

                @if (count($eventsInGroup) > 0)
                    <div class="mb-12">
                        <h2 class="font-heading text-2xl font-bold uppercase tracking-wide mb-6 flex items-center gap-3">
                            <span
                                class="w-3 h-3 rounded-full
                            @if ($status === 'ONGOING') bg-green-500 animate-pulse
                            @elseif($status === 'UPCOMING') bg-esport-gold
                            @else bg-gray-400 @endif">
                            </span>
                            {{ $statusTitle }}
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach ($eventsInGroup as $event)
                                @php
                                    // Tambahkan data helper ke event
                                    $event['type_label'] = $typeLabel($event['type']);
                                    $event['type_color'] = $typeColor($event['type']);
                                    $event['status_color'] = $statusColor($event['status']);
                                    $event['game_bg'] = $gameBg($event['game']);
                                    $event['game_name'] = $gameName($event['game']);
                                    $event['game_icon'] = $gameIcon($event['game']);
                                @endphp
                                @include('components.event.event-card', ['event' => $event])
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach

            <!-- Empty State -->
            @if (count($filteredEvents) === 0)
                <div class="text-center py-16">
                    <div
                        class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-card border border-border mb-4">
                        <i data-lucide="calendar-x" class="h-8 w-8 text-gray-400"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Tidak ada event ditemukan</h3>
                    <p class="text-gray-600 dark:text-gray-400 max-w-md mx-auto">
                        Coba gunakan filter yang berbeda atau periksa kembali kriteria pencarian Anda.
                    </p>
                    <a href="{{ url()->current() }}?type=all&game=all"
                        class="inline-flex items-center gap-2 mt-4 px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary/90 transition-colors">
                        <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                        Reset Filter
                    </a>
                </div>
            @endif
        </div>
    </section>
@endsection
