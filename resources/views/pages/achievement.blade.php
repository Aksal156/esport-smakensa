@extends('layouts.app')

@section('title', 'Prestasi - E-Sport SMAKENSA')

@section('meta')
    <meta name="description"
        content="Daftar prestasi dan pencapaian tim e-sport SMAKENSA. Juara di berbagai turnamen Mobile Legends, Free Fire, dan PUBG Mobile.">
@endsection

@section('content')
    <section class="py-16 md:py-24">
        <div class="container mx-auto px-4">
            <!-- Header -->
            <div class="text-center mb-16">
                <h1 class="font-heading text-4xl md:text-5xl font-bold uppercase tracking-tight mb-4">
                    PRESTASI <span class="text-primary">KAMI</span>
                </h1>
                <p class="text-muted-foreground max-w-2xl mx-auto">
                    Jejak prestasi dan pencapaian SMAKENSA dalam berbagai turnamen dan kompetisi e-sport.
                </p>
                <div class="esport-divider w-32 mx-auto mt-6"></div>
            </div>

            <!-- Stats Summary -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-16">
                <div class="text-center p-4 bg-card rounded-lg border border-border">
                    <div class="text-3xl mb-2">🥇</div>
                    <div class="font-heading text-2xl font-bold text-esport-gold">5</div>
                    <div class="text-sm text-muted-foreground">Juara 1</div>
                </div>
                <div class="text-center p-4 bg-card rounded-lg border border-border">
                    <div class="text-3xl mb-2">🥈</div>
                    <div class="font-heading text-2xl font-bold text-gray-400">1</div>
                    <div class="text-sm text-muted-foreground">Juara 2</div>
                </div>
                <div class="text-center p-4 bg-card rounded-lg border border-border">
                    <div class="text-3xl mb-2">🥉</div>
                    <div class="font-heading text-2xl font-bold text-amber-600">1</div>
                    <div class="text-sm text-muted-foreground">Juara 3</div>
                </div>
                <div class="text-center p-4 bg-card rounded-lg border border-border">
                    <div class="text-3xl mb-2">🏅</div>
                    <div class="font-heading text-2xl font-bold text-foreground">7</div>
                    <div class="text-sm text-muted-foreground">Total Prestasi</div>
                </div>
            </div>

            <!-- Timeline -->
            <div class="relative">
                <!-- Timeline Line -->
                <div class="absolute left-2 md:left-1/2 md:-translate-x-px top-0 bottom-0 w-0.5 bg-border"></div>

                <!-- Achievement Cards -->
                <div class="space-y-8">
                    @php
                        // Data prestasi (sementara hardcoded, nanti bisa dari database)
                        $achievements = [
                            [
                                'id' => 1,
                                'year' => 2024,
                                'tournament' => 'ENSALYMPICS 2024',
                                'game' => 'ml',
                                'rank' => 1,
                                'description' => 'Mengalahkan tim SMAN 1 Surabaya dengan skor 3-1 di final',
                                'teamMembers' => [
                                    'John Doe',
                                    'Jane Smith',
                                    'Bob Johnson',
                                    'Alice Brown',
                                    'Charlie Wilson',
                                ],
                            ],
                            [
                                'id' => 2,
                                'year' => 2023,
                                'tournament' => 'E-SPORT NASIONAL 2023',
                                'game' => 'ff',
                                'rank' => 1,
                                'description' => 'Juara setelah bertanding melawan 32 tim dari seluruh Indonesia',
                                'teamMembers' => ['David Lee', 'Sarah Connor', 'Mike Tyson', 'Lisa Wong'],
                            ],
                            [
                                'id' => 3,
                                'year' => 2023,
                                'tournament' => 'TURNamen PELAJAR JATIM',
                                'game' => 'pubgm',
                                'rank' => 3,
                                'description' => 'Mendapatkan peringkat 3 dari 50 tim peserta',
                                'teamMembers' => ['Kevin Hart', 'Emma Stone', 'Ryan Reynolds', 'Olivia Wilde'],
                            ],
                            [
                                'id' => 4,
                                'year' => 2022,
                                'tournament' => 'MOBILE LEGENDS SCHOOL CHAMPIONSHIP',
                                'game' => 'ml',
                                'rank' => 1,
                                'description' => 'Juara pertama setelah mengalahkan SMA Katolik Frateran',
                                'teamMembers' => ['Peter Parker', 'Mary Jane', 'Harry Osborn', 'Gwen Stacy'],
                            ],
                            [
                                'id' => 5,
                                'year' => 2022,
                                'tournament' => 'FREE FIRE BATTLE ROYALE',
                                'game' => 'ff',
                                'rank' => 2,
                                'description' => 'Runner-up dengan selisih poin yang tipis',
                                'teamMembers' => ['Tony Stark', 'Bruce Banner', 'Steve Rogers', 'Natasha Romanoff'],
                            ],
                            [
                                'id' => 6,
                                'year' => 2021,
                                'tournament' => 'PUBG MOBILE TOURNAMENT',
                                'game' => 'pubgm',
                                'rank' => 1,
                                'description' => 'Juara dengan 15 kill di final match',
                                'teamMembers' => ['Clark Kent', 'Lois Lane', 'Lex Luthor', 'Jimmy Olsen'],
                            ],
                            [
                                'id' => 7,
                                'year' => 2021,
                                'tournament' => 'VALORANT SCHOOL INVITATIONAL',
                                'game' => 'valorant',
                                'rank' => 1,
                                'description' => 'Memenangkan turnamen dengan strategi yang matang',
                                'teamMembers' => ['Bruce Wayne', 'Dick Grayson', 'Barbara Gordon', 'Tim Drake'],
                            ],
                        ];

                        // Sort by year descending
                        usort($achievements, function ($a, $b) {
                            return $b['year'] - $a['year'];
                        });
                    @endphp

                    @foreach ($achievements as $index => $achievement)
                        @include('components.achievement.achievement-card', [
                            'achievement' => $achievement,
                            'isLeft' => $index % 2 === 0,
                        ])
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
