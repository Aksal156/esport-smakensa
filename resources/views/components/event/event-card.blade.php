@if (isset($event) && is_array($event))
    <div
        class="sharp-card bg-card border border-border p-6 transition-all duration-300 hover:border-primary/50 hover:esport-glow group">
        <!-- Header -->
        <div class="flex items-start justify-between mb-4">
            <div class="flex items-center gap-2">
                <span class="{{ $event['type_color'] }} px-2 py-1 text-xs font-bold uppercase rounded">
                    {{ $event['type_label'] }}
                </span>
                <span class="{{ $event['status_color'] }} px-2 py-1 text-xs font-bold uppercase rounded">
                    {{ $event['status'] }}
                </span>
            </div>
            <div class="w-10 h-10 rounded bg-[{{ $event['game_bg'] }}] flex items-center justify-center">
                <img src="{{ asset('svg/' . $event['game_icon']) }}" alt="{{ $event['game_name'] }} icon" class="h-5 w-5">
            </div>
        </div>

        <!-- Event Name -->
        <h3
            class="font-heading text-xl font-bold uppercase tracking-wide mb-2 group-hover:text-primary transition-colors">
            {{ $event['name'] }}
        </h3>

        <!-- Game -->
        <p class="text-sm text-muted-foreground mb-4">
            {{ $event['game_name'] }}
        </p>

        <!-- Description -->
        @if (isset($event['description']) && $event['description'])
            <p class="text-sm text-muted-foreground mb-4 line-clamp-2">
                {{ $event['description'] }}
            </p>
        @endif

        <!-- Details -->
        <div class="flex flex-col gap-2 text-sm text-muted-foreground border-t border-border pt-4">
            <div class="flex items-center gap-2">
                <i data-lucide="calendar" class="h-4 w-4 text-primary"></i>
                <span>
                    {{ date('l, d F Y', strtotime($event['date'])) }}
                </span>
            </div>
            <div class="flex items-center gap-2">
                <i data-lucide="clock" class="h-4 w-4 text-primary"></i>
                <span>{{ $event['time'] }}</span>
            </div>
            <div class="flex items-center gap-2">
                <i data-lucide="map-pin" class="h-4 w-4 text-primary"></i>
                <span>{{ $event['location'] }}</span>
            </div>
        </div>
    </div>
@endif
