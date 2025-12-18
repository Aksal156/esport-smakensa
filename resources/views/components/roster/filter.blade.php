@props([
    'selectedGame' => 'all',
    'searchQuery' => '',
])

@php
    // Dummy games data dengan SVG
    $games = [
        ['id' => 'ml', 'name' => 'Mobile Legends', 'svg' => 'mobile-legends.svg'],
        ['id' => 'ff', 'name' => 'Free Fire', 'svg' => 'free-fire.svg'],
    ];

    // Cari nama game yang terpilih
    $selectedGameName = 'Semua Game';
    if ($selectedGame !== 'all') {
        foreach ($games as $game) {
            if ($game['id'] === $selectedGame) {
                $selectedGameName = $game['name'];
                break;
            }
        }
    }
@endphp

<div class="flex flex-col sm:flex-row gap-4 mb-8">
    <!-- Custom Game Filter -->
    <div class="relative w-full sm:w-[200px]" id="game-filter-container">
        <!-- Hidden input untuk form -->
        <input type="hidden" name="game" id="game-input" value="{{ $selectedGame }}">

        <!-- Dropdown Trigger -->
        <button type="button" id="game-filter-trigger"
            class="w-full px-3 py-2 bg-card border border-border rounded-md text-foreground text-left flex items-center justify-between hover:border-primary/50 transition-colors">
            <div class="flex items-center gap-2 truncate">
                @if ($selectedGame !== 'all')
                    @foreach ($games as $game)
                        @if ($game['id'] === $selectedGame)
                            <img src="{{ asset('svg/' . $game['svg']) }}" alt="{{ $game['name'] }}"
                                class="w-4 h-4 flex-shrink-0">
                            <span class="truncate">{{ $game['name'] }}</span>
                        @endif
                    @endforeach
                @else
                    <img src="{{ asset('svg/games.svg') }}" alt="Semua Game" class="w-4 h-4 flex-shrink-0">
                    <span>Semua Game</span>
                @endif
            </div>
            <i data-lucide="chevron-down" id="game-filter-chevron" class="h-4 w-4 text-muted-foreground flex-shrink-0"></i>
        </button>

        <!-- Dropdown Menu -->
        <div id="game-filter-menu"
            class="absolute z-50 w-full mt-1 bg-card border border-border rounded-md shadow-lg max-h-60 overflow-auto hidden">
            <!-- All Games Option -->
            <div class="game-option px-3 py-2 hover:bg-secondary cursor-pointer flex items-center gap-2"
                data-value="all">
                <img src="{{ asset('svg/games.svg') }}" alt="Semua Game" class="w-4 h-4 flex-shrink-0">
                <span>Semua Game</span>
            </div>

            <!-- Game Options -->
            @foreach ($games as $game)
                <div class="game-option px-3 py-2 hover:bg-secondary cursor-pointer flex items-center gap-2"
                    data-value="{{ $game['id'] }}">
                    <img src="{{ asset('svg/' . $game['svg']) }}" alt="{{ $game['name'] }}"
                        class="w-4 h-4 flex-shrink-0">
                    <span>{{ $game['name'] }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Search -->
    <div class="relative flex-1">
        <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground"></i>

        <form method="GET" action="{{ url()->current() }}" id="search-form" class="w-full">
            <input type="hidden" name="game" id="game-input-form" value="{{ $selectedGame }}">
            <input type="text" name="search" placeholder="Cari anggota..." value="{{ $searchQuery }}"
                class="w-full pl-10 pr-4 py-2 bg-card border border-border rounded-md text-foreground focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                onkeyup="handleSearchKeyup(event)">
        </form>
    </div>
</div>

@push('styles')
    <style>
        .game-option.selected {
            background-color: rgba(59, 130, 246, 0.1);
            /* bg-primary/10 */
            color: var(--primary);
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('game-filter-container');
            const trigger = document.getElementById('game-filter-trigger');
            const menu = document.getElementById('game-filter-menu');
            const chevron = document.getElementById('game-filter-chevron');
            const gameInput = document.getElementById('game-input');
            const gameInputForm = document.getElementById('game-input-form');
            const form = document.getElementById('search-form');
            const options = document.querySelectorAll('.game-option');

            // Toggle dropdown
            trigger.addEventListener('click', function(e) {
                e.stopPropagation();
                const isOpen = menu.classList.contains('hidden');

                if (isOpen) {
                    menu.classList.remove('hidden');
                    chevron.classList.add('rotate-180');
                } else {
                    menu.classList.add('hidden');
                    chevron.classList.remove('rotate-180');
                }
            });

            // Close dropdown ketika klik di luar
            document.addEventListener('click', function(e) {
                if (!container.contains(e.target)) {
                    menu.classList.add('hidden');
                    chevron.classList.remove('rotate-180');
                }
            });

            // Handle option selection
            options.forEach(option => {
                option.addEventListener('click', function() {
                    const value = this.getAttribute('data-value');
                    const text = this.querySelector('span').textContent;
                    const img = this.querySelector('img');

                    // Update trigger content
                    const triggerContent = trigger.querySelector('.flex');
                    if (value === 'all') {
                        triggerContent.innerHTML = `
                        <img src="{{ asset('svg/games.svg') }}" alt="Semua Game"
                        class="w-4 h-4 flex-shrink-0">
                        <span class="truncate">Semua Game</span>
                    `;
                    } else {
                        const imgSrc = img ? img.src : '';
                        const imgAlt = img ? img.alt : '';
                        triggerContent.innerHTML = `
                        <img src="${imgSrc}" alt="${imgAlt}" class="w-4 h-4 flex-shrink-0">
                        <span class="truncate">${text}</span>
                    `;
                    }

                    // Update selected state
                    options.forEach(opt => opt.classList.remove('selected'));
                    this.classList.add('selected');

                    // Update hidden inputs
                    gameInput.value = value;
                    gameInputForm.value = value;

                    // Close dropdown
                    menu.classList.add('hidden');
                    chevron.classList.remove('rotate-180');

                    // Submit form
                    setTimeout(() => {
                        form.submit();
                    }, 100);
                });
            });

            // Set selected option on load
            const currentValue = gameInput.value;
            options.forEach(option => {
                if (option.getAttribute('data-value') === currentValue) {
                    option.classList.add('selected');
                }
            });
        });

        function handleSearchKeyup(event) {
            if (event.key === 'Enter') {
                document.getElementById('search-form').submit();
            }
        }
    </script>
@endpush
