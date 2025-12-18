@php
    $stats = [
        [
            'icon' => 'users',
            'value' => '50+',
            'label' => 'Total Anggota',
        ],
        [
            'icon' => 'trophy',
            'value' => '15+',
            'label' => 'Total Prestasi',
        ],
        [
            'icon' => 'gamepad-2',
            'value' => '4',
            'label' => 'Game Aktif',
        ],
        [
            'icon' => 'calendar-days',
            'value' => '20+',
            'label' => 'Event per Tahun',
        ],
    ];
@endphp

<section class="py-16 bg-card">
    <div class="container">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
            @foreach ($stats as $index => $stat)
                <div key="{{ $stat['label'] }}" class="relative group" style="animation-delay: {{ $index * 100 }}ms">
                    <div
                        class="shield-card bg-secondary p-6 md:p-8 text-center transition-all duration-300 group-hover:bg-primary/10 group-hover:esport-glow">
                        <!-- Icon -->
                        <div
                            class="inline-flex items-center justify-center w-12 h-12 md:w-14 md:h-14 rounded-lg bg-primary/20 mb-4 group-hover:bg-primary/30 transition-colors">
                            <i data-lucide="{{ $stat['icon'] }}" class="h-6 w-6 md:h-7 md:w-7 text-primary"></i>
                        </div>

                        <!-- Value -->
                        <div class="font-heading text-3xl md:text-4xl font-bold text-foreground mb-1">
                            {{ $stat['value'] }}
                        </div>

                        <!-- Label -->
                        <div class="text-sm text-muted-foreground uppercase tracking-wide">
                            {{ $stat['label'] }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
