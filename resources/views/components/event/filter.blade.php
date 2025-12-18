<form method="GET" action="{{ url()->current() }}" id="filterForm">
    @php
        $games = [
            ['id' => 'ml', 'name' => 'Mobile Legends', 'svg' => 'mobile-legends.svg'],
            ['id' => 'ff', 'name' => 'Free Fire', 'svg' => 'free-fire.svg'],
        ];
    @endphp

    <div class="flex flex-col sm:flex-row gap-4 mb-8">
        <!-- Type Filter -->
        <div class="relative w-full sm:w-[200px]" id="type-filter-container">
            <input type="hidden" name="type" id="type-input" value="{{ $selectedType }}">

            <!-- Trigger -->
            <button type="button" id="type-filter-trigger"
                class="w-full px-3 py-2 bg-card border border-border rounded-md text-foreground text-left flex items-center justify-between hover:border-primary/50 transition-colors">
                <div class="flex items-center gap-2 truncate">
                    <i data-lucide="layout-grid" class="w-4 h-4 text-[#E31E48] flex-shrink-0"></i>
                    <span id="type-filter-text" class="truncate">
                        @if ($selectedType === 'all')
                            Semua Jenis
                        @elseif($selectedType === 'latihan')
                            Latihan
                        @elseif($selectedType === 'scrim')
                            Scrim
                        @elseif($selectedType === 'turnamen')
                            Turnamen
                        @else
                            Semua Jenis
                        @endif
                    </span>
                </div>
                <i data-lucide="chevron-down" id="type-filter-chevron"
                    class="w-4 h-4 text-muted-foreground flex-shrink-0"></i>
            </button>

            <!-- Dropdown Menu -->
            <div id="type-filter-menu"
                class="absolute z-50 w-full mt-1 bg-card border border-border rounded-lg shadow-lg max-h-60 overflow-auto hidden">
                @php
                    $typeOptions = [
                        'all' => ['label' => 'Semua Jenis', 'icon' => 'layout-grid', 'color' => 'text-[#E31E48]'],
                        'latihan' => ['label' => 'Latihan', 'icon' => 'dumbbell', 'color' => 'text-blue-400'],
                        'scrim' => ['label' => 'Scrim', 'icon' => 'swords', 'color' => 'text-purple-400'],
                        'turnamen' => ['label' => 'Turnamen', 'icon' => 'trophy', 'color' => 'text-amber-400'],
                    ];
                @endphp

                @foreach ($typeOptions as $value => $option)
                    <div class="type-option px-4 py-2 hover:bg-secondary cursor-pointer flex items-center gap-2"
                        data-value="{{ $value }}">
                        <i data-lucide="{{ $option['icon'] }}" class="w-4 h-4 {{ $option['color'] }}"></i>
                        <span>{{ $option['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Game Filter -->
        <div class="relative w-full sm:w-[200px]" id="game-filter-container">
            <input type="hidden" name="game" id="game-input" value="{{ $selectedGame }}">

            <!-- Trigger -->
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
                <i data-lucide="chevron-down" id="game-filter-chevron"
                    class="w-4 h-4 text-muted-foreground flex-shrink-0"></i>
            </button>

            <!-- Dropdown Menu -->
            <div id="game-filter-menu"
                class="absolute z-50 w-full mt-1 bg-card border border-border rounded-lg shadow-lg max-h-60 overflow-auto hidden">
                <!-- All Games Option -->
                <div class="game-option px-4 py-2 hover:bg-secondary cursor-pointer flex items-center gap-2"
                    data-value="all">
                    <img src="{{ asset('svg/games.svg') }}" alt="Semua Game" class="w-4 h-4 flex-shrink-0">
                    <span>Semua Game</span>
                </div>

                <!-- Game Options -->
                @foreach ($games as $game)
                    <div class="game-option px-4 py-2 hover:bg-secondary cursor-pointer flex items-center gap-2"
                        data-value="{{ $game['id'] }}">
                        <img src="{{ asset('svg/' . $game['svg']) }}" alt="{{ $game['name'] }}"
                            class="w-4 h-4 flex-shrink-0">
                        <span>{{ $game['name'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</form>

@push('styles')
    <style>
        .game-option.selected,
        .type-option.selected {
            background-color: rgba(59, 130, 246, 0.1);
            color: var(--primary);
        }

        .game-option.selected i,
        .type-option.selected i {
            color: var(--primary);
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Lucide icons
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }

            // Type Filter Functionality
            const typeContainer = document.getElementById('type-filter-container');
            const typeTrigger = document.getElementById('type-filter-trigger');
            const typeMenu = document.getElementById('type-filter-menu');
            const typeChevron = document.getElementById('type-filter-chevron');
            const typeInput = document.getElementById('type-input');
            const typeOptions = document.querySelectorAll('.type-option');
            const typeFilterText = document.getElementById('type-filter-text');

            // Game Filter Functionality
            const gameContainer = document.getElementById('game-filter-container');
            const gameTrigger = document.getElementById('game-filter-trigger');
            const gameMenu = document.getElementById('game-filter-menu');
            const gameChevron = document.getElementById('game-filter-chevron');
            const gameInput = document.getElementById('game-input');
            const gameOptions = document.querySelectorAll('.game-option');

            // Type Filter
            typeTrigger.addEventListener('click', function(e) {
                e.stopPropagation();
                const isOpen = typeMenu.classList.contains('hidden');

                if (isOpen) {
                    typeMenu.classList.remove('hidden');
                    typeChevron.classList.add('rotate-180');
                } else {
                    typeMenu.classList.add('hidden');
                    typeChevron.classList.remove('rotate-180');
                }
            });

            // Game Filter
            gameTrigger.addEventListener('click', function(e) {
                e.stopPropagation();
                const isOpen = gameMenu.classList.contains('hidden');

                if (isOpen) {
                    gameMenu.classList.remove('hidden');
                    gameChevron.classList.add('rotate-180');
                } else {
                    gameMenu.classList.add('hidden');
                    gameChevron.classList.remove('rotate-180');
                }
            });

            // Close dropdown ketika klik di luar
            document.addEventListener('click', function(e) {
                if (!typeContainer.contains(e.target)) {
                    typeMenu.classList.add('hidden');
                    typeChevron.classList.remove('rotate-180');
                }

                if (!gameContainer.contains(e.target)) {
                    gameMenu.classList.add('hidden');
                    gameChevron.classList.remove('rotate-180');
                }
            });

            // Handle type option selection
            typeOptions.forEach(option => {
                option.addEventListener('click', function() {
                    const value = this.getAttribute('data-value');
                    const label = this.querySelector('span').textContent;

                    // Update teks pada trigger
                    typeFilterText.textContent = label;

                    // Update selected state
                    typeOptions.forEach(opt => opt.classList.remove('selected'));
                    this.classList.add('selected');

                    // Update hidden input
                    typeInput.value = value;

                    // Close dropdown
                    typeMenu.classList.add('hidden');
                    typeChevron.classList.remove('rotate-180');

                    // Submit form immediately
                    document.getElementById('filterForm').submit();
                });
            });

            // Handle game option selection
            gameOptions.forEach(option => {
                option.addEventListener('click', function() {
                    const value = this.getAttribute('data-value');
                    const label = this.querySelector('span').textContent;
                    const img = this.querySelector('img');

                    // Update trigger content
                    const triggerContent = gameTrigger.querySelector('.flex');
                    if (value === 'all') {
                        triggerContent.innerHTML = `
                            <img src="{{ asset('svg/games.svg') }}" alt="Semua Game" class="w-4 h-4 flex-shrink-0">
                            <span class="truncate">Semua Game</span>
                        `;
                    } else {
                        triggerContent.innerHTML = `
                            <img src="${img.src}" alt="${img.alt}" class="w-4 h-4 flex-shrink-0">
                            <span class="truncate">${label}</span>
                        `;
                    }

                    // Update selected state
                    gameOptions.forEach(opt => opt.classList.remove('selected'));
                    this.classList.add('selected');

                    // Update hidden input
                    gameInput.value = value;

                    // Close dropdown
                    gameMenu.classList.add('hidden');
                    gameChevron.classList.remove('rotate-180');

                    // Submit form immediately
                    document.getElementById('filterForm').submit();
                });
            });

            // Set selected states on load
            const currentType = typeInput.value;
            const currentGame = gameInput.value;

            // Set selected untuk type filter
            typeOptions.forEach(option => {
                if (option.getAttribute('data-value') === currentType) {
                    option.classList.add('selected');

                    // Update icon pada trigger sesuai dengan yang dipilih
                    const icon = option.querySelector('i');
                    if (icon) {
                        const triggerIcon = typeTrigger.querySelector('i[data-lucide]');
                        if (triggerIcon) {
                            triggerIcon.setAttribute('data-lucide', icon.getAttribute('data-lucide'));
                            triggerIcon.className = icon.className;
                        }
                    }
                }
            });

            // Set selected untuk game filter
            gameOptions.forEach(option => {
                if (option.getAttribute('data-value') === currentGame) {
                    option.classList.add('selected');
                }
            });
        });
    </script>
@endpush
