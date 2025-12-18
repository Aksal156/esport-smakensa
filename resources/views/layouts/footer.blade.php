<?php
$siteConfig = config('site');
?>

<footer class="border-t border-border bg-card">
    <div class="container py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Logo & Description -->
            <div class="flex flex-col gap-4">
                <div class="flex items-center gap-3">
                    <i data-lucide="shield" class="h-10 w-10 text-primary"></i>
                    <div>
                        <h3 class="font-heading text-lg font-bold uppercase tracking-wider">
                            {{ $siteConfig['name'] }}
                        </h3>
                        <p class="text-xs text-muted-foreground">
                            {{ $siteConfig['tagline'] }}
                        </p>
                    </div>
                </div>
                <p class="text-sm text-muted-foreground">
                    Ekstrakurikuler E-Sport resmi {{ $siteConfig['school']['name'] }}. Membina prestasi, kedisiplinan,
                    dan sportivitas dalam dunia gaming kompetitif.
                </p>
            </div>

            <!-- Contact Info -->
            <div class="flex flex-col gap-4">
                <h4 class="font-heading text-sm font-bold uppercase tracking-wider text-foreground">
                    Kontak
                </h4>
                <div class="flex flex-col gap-3 text-sm text-muted-foreground">
                    <div class="flex items-start gap-2">
                        <i data-lucide="map-pin" class="h-4 w-4 mt-0.5 text-primary"></i>
                        <span>{{ $siteConfig['school']['address'] }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i data-lucide="phone" class="h-4 w-4 text-primary"></i>
                        <span>{{ $siteConfig['school']['phone'] }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i data-lucide="mail" class="h-4 w-4 text-primary"></i>
                        <span>{{ $siteConfig['school']['email'] }}</span>
                    </div>
                </div>
            </div>

            <!-- Social Media -->
            <div class="flex flex-col gap-4">
                <h4 class="font-heading text-sm font-bold uppercase tracking-wider text-foreground">
                    Sosial Media
                </h4>
                <div class="flex gap-3">
                    <a href="{{ $siteConfig['socialMedia']['instagram'] }}" target="_blank" rel="noopener noreferrer"
                        class="p-2 rounded-lg bg-secondary hover:bg-primary transition-colors group"
                        aria-label="Instagram">
                        <i data-lucide="instagram"
                            class="h-5 w-5 text-muted-foreground group-hover:text-primary-foreground"></i>
                    </a>
                    <a href="{{ $siteConfig['socialMedia']['youtube'] }}" target="_blank" rel="noopener noreferrer"
                        class="p-2 rounded-lg bg-secondary hover:bg-primary transition-colors group"
                        aria-label="YouTube">
                        <i data-lucide="youtube"
                            class="h-5 w-5 text-muted-foreground group-hover:text-primary-foreground"></i>
                    </a>
                    <a href="{{ $siteConfig['socialMedia']['discord'] }}" target="_blank" rel="noopener noreferrer"
                        class="p-2 rounded-lg bg-secondary hover:bg-primary transition-colors group"
                        aria-label="Discord">
                        <i data-lucide="message-circle"
                            class="h-5 w-5 text-muted-foreground group-hover:text-primary-foreground"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="mt-8 pt-8 border-t border-border">
            <div class="flex flex-col sm:flex-row justify-between items-center gap-4 text-sm text-muted-foreground">
                <p>© 2025 {{ $siteConfig['name'] }}. All rights reserved.</p>
                <p>Dibina oleh Pembina E-Sport & OSIS {{ $siteConfig['school']['name'] }}</p>
            </div>
        </div>
    </div>
</footer>
