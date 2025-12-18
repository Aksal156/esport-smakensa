@props(['player', 'gameName', 'gameIcon', 'isActive'])

<div class="group relative">
    <div
        class="sharp-card bg-card border border-border p-6 transition-all duration-300 hover:border-primary/50 hover:esport-glow {{ !$isActive ? 'opacity-60' : '' }}">
        <!-- Status Badge -->
        <div class="absolute top-4 right-4">
            <span
                class="px-2 py-1 text-xs font-bold uppercase tracking-wider rounded {{ $isActive ? 'bg-green-500/20 text-green-400' : 'bg-muted text-muted-foreground' }}">
                {{ $player['status'] }}
            </span>
        </div>

        <!-- Photo -->
        <div class="w-20 h-20 mx-auto mb-4 rounded-lg bg-secondary flex items-center justify-center overflow-hidden">
            @if (isset($player['photoUrl']) && $player['photoUrl'])
                <img src="{{ asset($player['photoUrl']) }}" alt="{{ $player['fullName'] }}"
                    class="w-full h-full object-cover">
            @else
                <i data-lucide="user" class="h-10 w-10 text-muted-foreground"></i>
            @endif
        </div>

        <!-- IGN -->
        <h3
            class="font-heading text-xl font-bold text-center uppercase tracking-wider mb-1 group-hover:text-primary transition-colors">
            {{ $player['ign'] }}
        </h3>

        <!-- Full Name -->
        <p class="text-sm text-muted-foreground text-center mb-3">
            {{ $player['fullName'] }}
        </p>

        <!-- Class -->
        <p class="text-xs text-muted-foreground text-center mb-4">
            {{ $player['class'] }}
        </p>

        <!-- Role & Game -->
        <div class="flex items-center justify-center gap-2 flex-wrap">
            <span class="px-3 py-1 text-xs font-bold uppercase tracking-wider rounded bg-primary/20 text-primary">
                {{ $player['role'] }}
            </span>
            <span class="px-3 py-1 text-xs rounded bg-secondary text-muted-foreground flex items-center gap-1">
                {!! $gameIcon !!} {{ $gameName }}
            </span>
        </div>
    </div>
</div>
