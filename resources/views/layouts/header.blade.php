<?php
$siteConfig = config('site');

// Cek halaman aktif
$currentPath = request()->path();
$isActive = function ($href) use ($currentPath) {
    return $href === '/' ? $currentPath === '' : str_starts_with($currentPath, ltrim($href, '/'));
};
?>

<header
    class="sticky top-0 z-50 w-full border-b border-border/50 bg-background/95 backdrop-blur supports-[backdrop-filter]:bg-background/60">
    <div class="container flex h-16 items-center justify-between">
        <!-- Logo -->
        <a href="/" class="flex items-center gap-3 group">
            <div class="relative">
                <i data-lucide="shield" class="h-10 w-10 text-primary transition-all group-hover:text-esport-gold"></i>
                <div class="absolute inset-0 bg-primary/20 blur-xl opacity-0 group-hover:opacity-100 transition-opacity">
                </div>
            </div>
            <div class="flex flex-col">
                <span class="font-heading text-lg font-bold uppercase tracking-wider text-foreground">
                    {{ $siteConfig['name'] }}
                </span>
                <span class="text-xs text-muted-foreground hidden sm:block">
                    {{ $siteConfig['tagline'] }}
                </span>
            </div>
        </a>

        <!-- Desktop Navigation -->
        <nav class="hidden lg:flex items-center gap-1">
            @foreach (array_slice($siteConfig['navigation'], 0, 7) as $item)
                <a href="{{ $item['href'] }}"
                    class="px-4 py-2 text-sm font-medium uppercase tracking-wide transition-colors {{ $isActive($item['href']) ? 'text-primary' : 'text-muted-foreground hover:text-foreground' }}">
                    {{ $item['name'] }}
                </a>
            @endforeach
        </nav>

        <!-- Login Button - Desktop -->
        <div class="hidden lg:block">
            <button
                class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-primary bg-transparent text-primary hover:bg-primary hover:text-primary-foreground h-10 px-4 py-2 font-heading uppercase tracking-wide">
                Login
            </button>
        </div>

        <!-- Mobile Menu Button -->
        <button class="lg:hidden p-2" onclick="toggleMobileMenu()" aria-label="Toggle menu">
            <i data-lucide="menu" class="h-6 w-6 text-foreground"></i>
        </button>
    </div>

    <!-- Mobile Navigation -->
    <nav id="mobile-menu" class="lg:hidden border-t border-border bg-background animate-fade-in" style="display: none;">
        <div class="container py-4 flex flex-col gap-2">
            @foreach (array_slice($siteConfig['navigation'], 0, 7) as $item)
                <a href="{{ $item['href'] }}" onclick="toggleMobileMenu()"
                    class="px-4 py-3 text-sm font-medium uppercase tracking-wide transition-colors rounded-md {{ $isActive($item['href']) ? 'text-primary bg-primary/10' : 'text-muted-foreground hover:text-foreground hover:bg-muted' }}">
                    {{ $item['name'] }}
                </a>
            @endforeach
            <button
                class="mt-2 inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-primary bg-transparent text-primary hover:bg-primary hover:text-primary-foreground h-10 px-4 py-2 font-heading uppercase tracking-wide">
                Login
            </button>
        </div>
    </nav>
</header>
