@extends('layouts.app')

@section('title', 'Tentang - E-Sport Sekolah')

@section('meta')
    <meta name="description"
        content="Profil dan sejarah tim E-Sport SMAKENSA. Menghadirkan prestasi dan inovasi dalam dunia e-sport pendidikan.">
@endsection

@section('content')
    <section class="py-16 md:py-24">
        <div class="container mx-auto px-4">
            <!-- Header -->
            <div class="text-center mb-16">
                <h1 class="font-heading text-4xl md:text-5xl font-bold uppercase tracking-tight mb-4">
                    TENTANG <span class="text-primary">KAMI</span>
                </h1>
                <p class="text-muted-foreground max-w-2xl mx-auto">
                    Mengenal lebih dalam tentang tim E-Sport SMAKENSA, visi, misi, dan perjalanan kami dalam dunia
                    kompetisi e-sport.
                </p>
                <div class="esport-divider w-32 mx-auto mt-6"></div>
            </div>

            <!-- Hero Section -->
            <div class="grid md:grid-cols-2 gap-8 mb-16 items-center">
                <div class="order-2 md:order-1">
                    <div class="bg-gradient-to-br from-primary/10 to-primary/5 border border-border p-2 rounded-xl">
                        <img src="https://images.unsplash.com/photo-1542751371-adc38448a05e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80"
                            alt="Tim E-Sport SMAKENSA" class="rounded-lg w-full h-64 md:h-80 object-cover">
                    </div>
                </div>
                <div class="order-1 md:order-2">
                    <h2 class="font-heading text-3xl font-bold uppercase mb-4">
                        <span class="text-primary">SMAKENSA</span> E-SPORT
                    </h2>
                    <p class="text-muted-foreground mb-4">
                        Tim E-Sport SMAKENSA didirikan pada tahun 2020 sebagai wadah bagi siswa-siswi yang memiliki
                        bakat dan minat dalam bidang gaming kompetitif. Sejak berdiri, kami telah konsisten menorehkan
                        prestasi di berbagai turnamen tingkat regional maupun nasional.
                    </p>
                    <p class="text-muted-foreground mb-6">
                        Kami percaya bahwa e-sport bukan sekadar permainan, tetapi juga sarana untuk mengembangkan
                        keterampilan strategi, kerjasama tim, dan disiplin yang dapat diterapkan dalam kehidupan sehari-hari
                        maupun akademik.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <div class="text-center p-3 bg-card rounded-lg border border-border min-w-[120px]">
                            <div class="font-heading text-2xl font-bold text-primary">4+</div>
                            <div class="text-sm text-muted-foreground">Tahun Berdiri</div>
                        </div>
                        <div class="text-center p-3 bg-card rounded-lg border border-border min-w-[120px]">
                            <div class="font-heading text-2xl font-bold text-primary">50+</div>
                            <div class="text-sm text-muted-foreground">Anggota Aktif</div>
                        </div>
                        <div class="text-center p-3 bg-card rounded-lg border border-border min-w-[120px]">
                            <div class="font-heading text-2xl font-bold text-primary">15+</div>
                            <div class="text-sm text-muted-foreground">Turnamen</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Visi & Misi -->
            <div class="grid md:grid-cols-2 gap-8 mb-16">
                <!-- Visi -->
                <div
                    class="bg-card border border-border p-6 sharp-card hover:border-primary/50 transition-all duration-300">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-12 h-12 rounded-lg bg-primary/10 flex items-center justify-center">
                            <i data-lucide="target" class="h-6 w-6 text-primary"></i>
                        </div>
                        <h3 class="font-heading text-2xl font-bold uppercase">Visi</h3>
                    </div>
                    <p class="text-muted-foreground mb-4">
                        Menjadi pusat pengembangan bakat e-sport terdepan di tingkat sekolah menengah yang mencetak
                        atlet berprestasi, berkarakter, dan berwawasan global.
                    </p>
                    <ul class="space-y-2">
                        <li class="flex items-start gap-2">
                            <i data-lucide="check-circle" class="h-5 w-5 text-primary mt-0.5"></i>
                            <span class="text-foreground">Membentuk atlet e-sport yang berprestasi nasional</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i data-lucide="check-circle" class="h-5 w-5 text-primary mt-0.5"></i>
                            <span class="text-foreground">Mengembangkan ekosistem e-sport yang sehat di sekolah</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i data-lucide="check-circle" class="h-5 w-5 text-primary mt-0.5"></i>
                            <span class="text-foreground">Menjadi role model e-sport pendidikan di Indonesia</span>
                        </li>
                    </ul>
                </div>

                <!-- Misi -->
                <div
                    class="bg-card border border-border p-6 sharp-card hover:border-primary/50 transition-all duration-300">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-12 h-12 rounded-lg bg-primary/10 flex items-center justify-center">
                            <i data-lucide="flag" class="h-6 w-6 text-primary"></i>
                        </div>
                        <h3 class="font-heading text-2xl font-bold uppercase">Misi</h3>
                    </div>
                    <p class="text-muted-foreground mb-4">
                        Mengimplementasikan program pengembangan e-sport secara komprehensif melalui berbagai
                        pendekatan strategis:
                    </p>
                    <ul class="space-y-2">
                        <li class="flex items-start gap-2">
                            <div class="w-6 h-6 rounded-full bg-primary/10 flex items-center justify-center flex-shrink-0">
                                <span class="text-xs font-bold text-primary">1</span>
                            </div>
                            <span class="text-foreground">Menyelenggarakan pelatihan dan pembinaan rutin</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <div class="w-6 h-6 rounded-full bg-primary/10 flex items-center justify-center flex-shrink-0">
                                <span class="text-xs font-bold text-primary">2</span>
                            </div>
                            <span class="text-foreground">Mengikuti kompetisi regional dan nasional</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <div class="w-6 h-6 rounded-full bg-primary/10 flex items-center justify-center flex-shrink-0">
                                <span class="text-xs font-bold text-primary">3</span>
                            </div>
                            <span class="text-foreground">Membangun jaringan dengan komunitas e-sport</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <div class="w-6 h-6 rounded-full bg-primary/10 flex items-center justify-center flex-shrink-0">
                                <span class="text-xs font-bold text-primary">4</span>
                            </div>
                            <span class="text-foreground">Mengedukasi tentang e-sport yang bertanggung jawab</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Game yang Diikuti -->
            <div class="mb-16">
                <h2 class="font-heading text-3xl font-bold uppercase text-center mb-8">
                    <span class="text-primary">GAME</span> YANG DIIKUTI
                </h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 justify-center">
                    @php
                        $games = [
                            [
                                'name' => 'Mobile Legends',
                                'svg' => 'mobile-legends.svg',
                                'bg-color' => '#EAF3FF',
                                'teams' => 3,
                            ],
                            [
                                'name' => 'Free Fire',
                                'svg' => 'free-fire.svg',
                                'bg-color' => '#FFF1E6',
                                'teams' => 2,
                            ],
                        ];
                        $gameCount = count($games);
                    @endphp

                    @foreach ($games as $game)
                        <div
                            class="bg-card border border-border p-4 sharp-card hover:border-primary/50 transition-all duration-300
                {{ $gameCount < 4 ? 'md:col-start-' . ($loop->iteration + 1) : '' }}">
                            <div class="flex items-center justify-between mb-3">
                                <div
                                    class="w-10 h-10 rounded-lg bg-[{{ $game['bg-color'] }}] flex items-center justify-center">
                                    <img src="{{ asset('svg/' . $game['svg']) }}" alt="{{ $game['name'] }} icon"
                                        class="h-5 w-5">
                                </div>
                                <span class="text-xs px-2 py-1 rounded bg-secondary text-foreground">
                                    {{ $game['teams'] }} Tim
                                </span>
                            </div>
                            <h4 class="font-heading text-lg font-bold uppercase">{{ $game['name'] }}</h4>
                            <p class="text-xs text-muted-foreground mt-1">Kompetitif & Tournament</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Struktur Tim -->
            <div class="mb-16">
                <h2 class="font-heading text-3xl font-bold uppercase text-center mb-8">
                    <span class="text-primary">STRUKTUR</span> TIM
                </h2>
                <div class="grid md:grid-cols-4 gap-4">
                    @php
                        $structure = [
                            [
                                'role' => 'Pelatih',
                                'name' => 'Budi Santoso',
                                'description' => 'Head Coach & Strategist',
                                'icon' => 'award',
                            ],
                            [
                                'role' => 'Kapten',
                                'name' => 'Rizky Pratama',
                                'description' => 'Team Leader & Shot Caller',
                                'icon' => 'shield',
                            ],
                            [
                                'role' => 'Manajer',
                                'name' => 'Siti Aisyah',
                                'description' => 'Manager & Coordinator',
                                'icon' => 'briefcase',
                            ],
                            [
                                'role' => 'Analis',
                                'name' => 'Andi Wijaya',
                                'description' => 'Game Analyst & Scout',
                                'icon' => 'bar-chart',
                            ],
                        ];
                    @endphp

                    @foreach ($structure as $member)
                        <div
                            class="bg-card border border-border p-5 sharp-card hover:border-primary/50 transition-all duration-300 text-center">
                            <div class="w-16 h-16 rounded-full bg-primary/10 flex items-center justify-center mx-auto mb-4">
                                <i data-lucide="{{ $member['icon'] }}" class="h-8 w-8 text-primary"></i>
                            </div>
                            <h4 class="font-heading text-lg font-bold uppercase text-primary">{{ $member['role'] }}</h4>
                            <h5 class="font-bold text-foreground mb-1">{{ $member['name'] }}</h5>
                            <p class="text-sm text-muted-foreground">{{ $member['description'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Fasilitas -->
            <div
                class="bg-card border border-border p-6 sharp-card hover:border-primary/50 transition-all duration-300 mb-16">
                <h2 class="font-heading text-3xl font-bold uppercase text-center mb-8">
                    <span class="text-primary">FASILITAS</span> KAMI
                </h2>
                <div class="grid md:grid-cols-3 gap-6">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-lg bg-primary/10 flex items-center justify-center flex-shrink-0">
                            <i data-lucide="monitor" class="h-6 w-6 text-primary"></i>
                        </div>
                        <div>
                            <h4 class="font-heading text-lg font-bold uppercase mb-2">Gaming Station</h4>
                            <p class="text-muted-foreground">10 unit PC gaming dengan spesifikasi tinggi dan perangkat
                                gaming profesional.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-lg bg-primary/10 flex items-center justify-center flex-shrink-0">
                            <i data-lucide="wifi" class="h-6 w-6 text-primary"></i>
                        </div>
                        <div>
                            <h4 class="font-heading text-lg font-bold uppercase mb-2">Internet Dedicated</h4>
                            <p class="text-muted-foreground">Koneksi internet stabil dengan bandwidth khusus untuk
                                kebutuhan gaming.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-lg bg-primary/10 flex items-center justify-center flex-shrink-0">
                            <i data-lucide="video" class="h-6 w-6 text-primary"></i>
                        </div>
                        <div>
                            <h4 class="font-heading text-lg font-bold uppercase mb-2">Streaming Setup</h4>
                            <p class="text-muted-foreground">Perangkat streaming lengkap untuk latihan dan turnamen online.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CTA Section -->
            <div
                class="text-center bg-gradient-to-r from-primary/10 to-primary/5 border border-primary/20 p-8 sharp-card hover:border-primary/50 transition-all duration-300">
                <h2 class="font-heading text-3xl font-bold uppercase mb-4">
                    GABUNG <span class="text-primary">BERSAMA KAMI</span>
                </h2>
                <p class="text-muted-foreground max-w-2xl mx-auto mb-6">
                    Punya bakat di dunia gaming? Ingin berkembang dan berprestasi bersama tim?
                    Bergabunglah dengan komunitas E-Sport SMAKENSA!
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="/register" class="btn-primary px-6 py-3 inline-flex items-center gap-2">
                        <i data-lucide="user-plus" class="h-5 w-5"></i>
                        Daftar Sekarang
                    </a>
                    <a href="/contact" class="btn-outline px-6 py-3 inline-flex items-center gap-2">
                        <i data-lucide="message-circle" class="h-5 w-5"></i>
                        Kontak Kami
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
