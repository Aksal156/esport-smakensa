@php
    // Data dummy events - nanti bisa diganti dengan data dari database
    $eventsData = [
        [
            'id' => 1,
            'name' => 'Turnamen Mobile Legends SMA Se-Kota',
            'game' => 'ml',
            'status' => 'UPCOMING',
            'date' => '2024-12-15',
            'location' => 'SMA Negeri 1 Kota',
        ],
        [
            'id' => 2,
            'name' => 'Free Fire Weekly Tournament',
            'game' => 'ff',
            'status' => 'ONGOING',
            'date' => '2024-12-10',
            'location' => 'Online',
        ],
        [
            'id' => 3,
            'name' => 'Esport Championship 2024',
            'game' => 'all',
            'status' => 'UPCOMING',
            'date' => '2024-12-20',
            'location' => 'Gedung Olahraga Kota',
        ],
    ];

    function getStatusColor($status)
    {
        switch ($status) {
            case 'UPCOMING':
                return 'bg-yellow-500/20 text-yellow-500';
            case 'ONGOING':
                return 'bg-green-500/20 text-green-500';
            case 'COMPLETED':
                return 'bg-blue-500/20 text-blue-500';
            default:
                return 'bg-gray-500/20 text-gray-500';
        }
    }

    function getGameName($game)
    {
        switch ($game) {
            case 'ml':
                return 'Mobile Legends';
            case 'ff':
                return 'Free Fire';
            case 'valo':
                return 'Valorant';
            default:
                return 'Multi Game';
        }
    }

    $upcomingEvents = array_filter($eventsData, function ($e) {
        return $e['status'] === 'UPCOMING' || $e['status'] === 'ONGOING';
    });
    $upcomingEvents = array_slice($upcomingEvents, 0, 3);
@endphp

<section class="py-16 md:py-24">
    <div class="container">
        <!-- Section Header -->
        <div class="text-center mb-12">
            <h2 class="font-heading text-3xl md:text-4xl font-bold uppercase tracking-tight mb-4">
                Event & Turnamen <span class="text-primary">Mendatang</span>
            </h2>
            <div class="esport-divider w-32 mx-auto"></div>
        </div>

        <!-- Events Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            @foreach ($upcomingEvents as $event)
                <div key="{{ $event['id'] }}"
                    class="sharp-card bg-card border border-border p-6 transition-all duration-300 hover:border-primary/50 hover:esport-glow group">
                    <!-- Status Badge -->
                    <div class="flex justify-between items-start mb-4">
                        <span
                            class="px-3 py-1 text-xs font-bold uppercase tracking-wider rounded {{ getStatusColor($event['status']) }}">
                            {{ $event['status'] }}
                        </span>
                        <span class="text-2xl">
                            @if ($event['game'] === 'all')
                                <i data-lucide="trophy" class="h-6 w-6"></i>
                            @elseif($event['game'] === 'ml')
                                <i data-lucide="sword" class="h-6 w-6"></i>
                            @elseif($event['game'] === 'ff')
                                <i data-lucide="flame" class="h-6 w-6"></i>
                            @else
                                <i data-lucide="target" class="h-6 w-6"></i>
                            @endif
                        </span>
                    </div>

                    <!-- Event Name -->
                    <h3
                        class="font-heading text-xl font-bold uppercase mb-2 group-hover:text-primary transition-colors">
                        {{ $event['name'] }}
                    </h3>

                    <!-- Game -->
                    <p class="text-sm text-muted-foreground mb-4">
                        {{ $event['game'] === 'all' ? 'Multi Game' : getGameName($event['game']) }}
                    </p>

                    <!-- Details -->
                    <div class="flex flex-col gap-2 text-sm text-muted-foreground">
                        <div class="flex items-center gap-2">
                            <i data-lucide="calendar-days" class="h-4 w-4 text-primary"></i>
                            <span>{{ date('l, d F Y', strtotime($event['date'])) }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i data-lucide="map-pin" class="h-4 w-4 text-primary"></i>
                            <span>{{ $event['location'] }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- View All Button -->
        <div class="text-center">
            <a href="/"
                class="inline-flex items-center justify-center rounded-md text-sm font-heading uppercase tracking-wide font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-10 px-4 py-2">
                Lihat Semua Event
                <i data-lucide="arrow-right" class="ml-2 h-4 w-4"></i>
            </a>
        </div>
    </div>
</section>
