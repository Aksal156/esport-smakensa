@php
    // Fungsi helper untuk icon ranking
    $rankIcons = [
        1 => '🥇',
        2 => '🥈',
        3 => '🥉',
    ];

    $rankLabels = [
        1 => 'Juara 1',
        2 => 'Juara 2',
        3 => 'Juara 3',
    ];

    $gameNames = [
        'ml' => 'Mobile Legends',
        'ff' => 'Free Fire',
        'pubgm' => 'PUBG Mobile',
        'valorant' => 'Valorant',
        'codm' => 'Call of Duty: Mobile',
    ];

    $getRankIcon = fn($rank) => $rankIcons[$rank] ?? '🏅';
    $getRankLabel = fn($rank) => $rankLabels[$rank] ?? 'Peserta';
    $getGameName = fn($game) => $gameNames[$game] ?? $game;

    $cardClasses =
        'ml-8 md:ml-0 md:w-[calc(50%-2rem)] sharp-card bg-card border border-border p-6 transition-all duration-300 hover:border-primary/50 hover:esport-glow';
    if ($isLeft) {
        $cardClasses .= ' md:mr-auto';
    } else {
        $cardClasses .= ' md:ml-auto';
    }
@endphp

<div class="relative flex items-center gap-4 md:gap-8 {{ $isLeft ? 'md:flex-row' : 'md:flex-row-reverse' }}">
    <!-- Timeline Dot -->
    <div
        class="absolute left-0 md:left-1/2 md:-translate-x-1/2 w-4 h-4 rounded-full bg-primary border-4 border-background z-10">
    </div>

    <!-- Card -->
    <div class="{{ $cardClasses }}">
        <!-- Year & Rank -->
        <div class="flex items-center justify-between mb-4">
            <span class="text-sm font-bold text-primary">{{ $achievement['year'] }}</span>
            <div class="flex items-center gap-2">
                <span class="text-2xl">{{ $getRankIcon($achievement['rank']) }}</span>
                <span class="font-heading text-sm font-bold uppercase text-esport-gold">
                    {{ $getRankLabel($achievement['rank']) }}
                </span>
            </div>
        </div>

        <!-- Tournament Name -->
        <h3 class="font-heading text-lg font-bold uppercase tracking-wide mb-2">
            {{ $achievement['tournament'] }}
        </h3>

        <!-- Game -->
        <div class="flex items-center gap-2 mb-3">
            <i data-lucide="trophy" class="h-4 w-4 text-primary"></i>
            <span class="text-sm text-muted-foreground">
                {{ $getGameName($achievement['game']) }}
            </span>
        </div>

        <!-- Description -->
        @if (!empty($achievement['description']))
            <p class="text-sm text-muted-foreground mb-4">
                {{ $achievement['description'] }}
            </p>
        @endif

        <!-- Team Members -->
        <div class="flex items-center gap-2 flex-wrap">
            <i data-lucide="users" class="h-4 w-4 text-muted-foreground"></i>
            <div class="flex flex-wrap gap-1">
                @foreach ($achievement['teamMembers'] as $member)
                    <span class="px-2 py-0.5 text-xs rounded bg-secondary text-muted-foreground">
                        {{ $member }}
                    </span>
                @endforeach
            </div>
        </div>
    </div>
</div>
