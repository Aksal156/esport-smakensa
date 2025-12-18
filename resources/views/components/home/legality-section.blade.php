<section class="py-16 bg-card">
    <div class="container">
        <div class="max-w-3xl mx-auto text-center">
            <!-- School Badge -->
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-primary/20 mb-6">
                <i data-lucide="trophy" class="h-10 w-10 text-primary"></i>
            </div>

            <!-- Title -->
            <h2 class="font-heading text-2xl md:text-3xl font-bold uppercase tracking-tight mb-4">
                Ekstrakurikuler <span class="text-primary">Resmi</span>
            </h2>

            <!-- Description -->
            <p class="text-muted-foreground mb-8 max-w-xl mx-auto">
                {{ config('site.name', 'E-Sport SMK') }} adalah ekstrakurikuler e-sport yang disahkan dan dibina secara
                resmi oleh sekolah.
            </p>

            <!-- Legitimacy Points -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div class="flex flex-col items-center gap-3 p-4">
                    <div class="w-12 h-12 rounded-lg bg-secondary flex items-center justify-center">
                        <i data-lucide="handshake" class="h-6 w-6 text-esport-gold"></i>
                    </div>
                    <div>
                        <h4 class="font-heading text-sm font-bold uppercase">Disahkan Kepsek</h4>
                        <p class="text-xs text-muted-foreground">SK Kepala Sekolah</p>
                    </div>
                </div>

                <div class="flex flex-col items-center gap-3 p-4">
                    <div class="w-12 h-12 rounded-lg bg-secondary flex items-center justify-center">
                        <i data-lucide="book-open" class="h-6 w-6 text-esport-gold"></i>
                    </div>
                    <div>
                        <h4 class="font-heading text-sm font-bold uppercase">Pembina Resmi</h4>
                        <p class="text-xs text-muted-foreground">Guru Pembimbing</p>
                    </div>
                </div>

                <div class="flex flex-col items-center gap-3 p-4">
                    <div class="w-12 h-12 rounded-lg bg-secondary flex items-center justify-center">
                        <i data-lucide="users" class="h-6 w-6 text-esport-gold"></i>
                    </div>
                    <div>
                        <h4 class="font-heading text-sm font-bold uppercase">Dukungan OSIS</h4>
                        <p class="text-xs text-muted-foreground">Koordinasi Ekskul</p>
                    </div>
                </div>
            </div>

            <!-- School Name -->
            <div class="mt-8 pt-8 border-t border-border">
                <p class="text-sm text-muted-foreground">
                    Di bawah naungan <span
                        class="text-foreground font-medium">{{ config('site.school.name', 'SMA Negeri 1') }}</span>
                </p>
            </div>
        </div>
    </div>
</section>
