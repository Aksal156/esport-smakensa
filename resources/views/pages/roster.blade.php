@extends('layouts.app')

@section('title', 'Roster - E-Sport Sekolah')

@php
    // Get filter parameters from URL
    $selectedGame = request()->get('game', 'all');
    $searchQuery = request()->get('search', '');

    // Dummy roster data
    $rosterData = [
        [
            'id' => 1,
            'ign' => 'ShadowStrike',
            'fullName' => 'Ahmad Rizki',
            'class' => 'XII IPA 1',
            'game' => 'ml',
            'role' => 'Jungler',
            'status' => 'ACTIVE',
            'photoUrl' => null,
        ],
        [
            'id' => 2,
            'ign' => 'FrostMage',
            'fullName' => 'Siti Nurhaliza',
            'class' => 'XII IPA 3',
            'game' => 'ml',
            'role' => 'Mage',
            'status' => 'ACTIVE',
            'photoUrl' => null,
        ],
        [
            'id' => 3,
            'ign' => 'BlazeRunner',
            'fullName' => 'Budi Santoso',
            'class' => 'XI IPS 2',
            'game' => 'ff',
            'role' => 'Rusher',
            'status' => 'ACTIVE',
            'photoUrl' => null,
        ],
        [
            'id' => 4,
            'ign' => 'ThunderTank',
            'fullName' => 'Rizky Pratama',
            'class' => 'XI IPA 1',
            'game' => 'ml',
            'role' => 'Tank',
            'status' => 'ACTIVE',
            'photoUrl' => null,
        ],
        [
            'id' => 5,
            'ign' => 'PhoenixFlame',
            'fullName' => 'Maya Indah',
            'class' => 'XII IPS 1',
            'game' => 'ff',
            'role' => 'Support',
            'status' => 'INACTIVE',
            'photoUrl' => null,
        ],
        [
            'id' => 6,
            'ign' => 'VenomShot',
            'fullName' => 'Lisa Permata',
            'class' => 'XII IPA 4',
            'game' => 'ml',
            'role' => 'Marksman',
            'status' => 'ACTIVE',
            'photoUrl' => null,
        ],
        [
            'id' => 7,
            'ign' => 'IronGuard',
            'fullName' => 'Hendra Setiawan',
            'class' => 'XI IPS 3',
            'game' => 'ff',
            'role' => 'Leader',
            'status' => 'ACTIVE',
            'photoUrl' => null,
        ],
        [
            'id' => 8,
            'ign' => 'CrystalHeal',
            'fullName' => 'Nadia Putri',
            'class' => 'XII IPA 2',
            'game' => 'ml',
            'role' => 'Support',
            'status' => 'ACTIVE',
            'photoUrl' => null,
        ],
        [
            'id' => 9,
            'ign' => 'WindWalker',
            'fullName' => 'Rama Aditya',
            'class' => 'XI IPA 3',
            'game' => 'ff',
            'role' => 'Fighter',
            'status' => 'ACTIVE',
            'photoUrl' => null,
        ],
        [
            'id' => 10,
            'ign' => 'WindWalker',
            'fullName' => 'Rama Aditya',
            'class' => 'XI IPA 3',
            'game' => 'pubg',
            'role' => 'Fighter',
            'status' => 'ACTIVE',
            'photoUrl' => null,
        ],
    ];

    // Function to get game name
    function getGameName($gameId)
    {
        $games = [
            'ml' => 'Mobile Legends',
            'ff' => 'Free Fire',
        ];
        return $games[$gameId] ?? 'Unknown Game';
    }

    // Function to get game icon
    function getGameIcon($gameId)
    {
        $icons = [
            'ml' => '<i data-lucide="gamepad-2" class="w-3 h-3 inline-block"></i>',
            'ff' => '<i data-lucide="flame" class="w-3 h-3 inline-block"></i>',
        ];
        return $icons[$gameId] ?? '<i data-lucide="swords" class="w-3 h-3 inline-block"></i>';
    }

    // Filter players
    $filteredPlayers = collect($rosterData)->filter(function ($player) use ($selectedGame, $searchQuery) {
        $matchesGame = $selectedGame === 'all' || $player['game'] === $selectedGame;
        $matchesSearch =
            empty($searchQuery) ||
            stripos($player['ign'], $searchQuery) !== false ||
            stripos($player['fullName'], $searchQuery) !== false;

        return $matchesGame && $matchesSearch;
    });

    // Check if there are any players
    $hasPlayers = $filteredPlayers->isNotEmpty();

    // Group players only if there are players
    if ($hasPlayers) {
        if ($selectedGame !== 'all') {
            $groupedPlayers = [$selectedGame => $filteredPlayers->values()->all()];
        } else {
            $groupedPlayers = $filteredPlayers->groupBy('game')->toArray();
        }
    }

    // Site config (dummy)
    $siteConfig = config('site');
@endphp

@push('meta')
    <meta name="description"
        content="Daftar roster tim e-sport {{ $siteConfig['name'] }}. Lihat pemain Mobile Legends, Free Fire, dan PUBG Mobile.">
@endpush

@section('content')
    <section class="py-16 md:py-24">
        <div class="container">
            <!-- Header -->
            <div class="text-center mb-12">
                <h1 class="font-heading text-4xl md:text-5xl font-bold uppercase tracking-tight mb-4">
                    TIM <span class="text-primary">ROSTER</span>
                </h1>
                <p class="text-muted-foreground max-w-2xl mx-auto">
                    Daftar lengkap anggota tim e-sport {{ $siteConfig['name'] }}.
                    Para pejuang yang siap membawa nama sekolah di arena kompetisi.
                </p>
                <div class="esport-divider w-32 mx-auto mt-6"></div>
            </div>

            <!-- Filter -->
            @include('components.roster.filter', [
                'selectedGame' => $selectedGame,
                'searchQuery' => $searchQuery,
            ])

            <!-- Players Grid -->
            @if ($hasPlayers)
                @foreach ($groupedPlayers as $gameId => $players)
                    <div class="mb-12">
                        @if ($selectedGame === 'all')
                            <h2
                                class="font-heading text-2xl font-bold uppercase tracking-wide mb-6 flex items-center gap-3">
                                    @if ($gameId === 'ml')
                                        <img src="{{ asset('svg/mobile-legends.svg') }}" alt="Mobile Legends icon"
                                        class="h-5 w-5">
                                    @elseif($gameId === 'ff')
                                        <img src="{{ asset('svg/free-fire.svg') }}" alt="Free Fire icon"
                                        class="h-5 w-5">
                                    @else
                                        <img src="{{ asset('svg/unknow-games.svg') }}" alt="Unknown Games icon"
                                        class="h-5 w-5 transform scale-[1.50]">
                                    @endif
                                {{ getGameName($gameId) }}
                            </h2>
                        @endif

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                            @foreach ($players as $player)
                                @include('components.roster.player-card', [
                                    'player' => $player,
                                    'gameName' => getGameName($player['game']),
                                    'gameIcon' => getGameIcon($player['game']),
                                    'isActive' => $player['status'] === 'ACTIVE',
                                ])
                            @endforeach
                        </div>
                    </div>
                @endforeach
            @else
                <!-- Empty State -->
                <div class="text-center py-16">
                    <div
                        class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-card border border-border mb-4">
                        <i data-lucide="users" class="h-8 w-8 text-gray-400"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Tidak ada anggota ditemukan</h3>
                    <p class="text-gray-600 dark:text-gray-400 max-w-md mx-auto">
                        Coba gunakan filter yang berbeda atau periksa kembali kriteria pencarian Anda.
                    </p>
                </div>
            @endif
        </div>
    </section>
@endsection
