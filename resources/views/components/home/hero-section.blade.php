<section class="relative min-h-[85vh] flex items-center justify-center overflow-hidden">
    <!-- Background -->
    <div class="absolute inset-0 esport-gradient"></div>

    <!-- Pattern Overlay -->
    <div class="absolute inset-0 opacity-10"
        style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.4\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')">
    </div>

    <!-- Glow Effects -->
    <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-primary/20 rounded-full blur-[100px]"></div>
    <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-esport-gold/10 rounded-full blur-[100px]"></div>

    <!-- Content -->
    <div class="container relative z-10 text-center px-4">
        <div class="animate-fade-in">
            <!-- Badge -->
            <div
                class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary/20 border border-primary/30 mb-6">
                <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                <span class="text-sm font-medium text-primary uppercase tracking-wider">
                    Ekstrakurikuler Resmi
                </span>
            </div>

            <!-- Main Heading -->
            <h1
                class="font-heading text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-bold uppercase tracking-tight mb-4">
                <span class="text-foreground">EKSTRAKURIKULER</span>
                <br />
                <span class="text-gradient">E-SPORT RESMI SMA</span>
            </h1>

            <!-- Subheading -->
            <p class="text-lg sm:text-xl md:text-2xl text-muted-foreground max-w-2xl mx-auto mb-8">
                {{ config('site.description', 'Komunitas e-sport resmi sekolah untuk mengembangkan bakat gaming siswa dalam lingkungan yang sehat dan kompetitif.') }}
            </p>

            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="/"
                    class="inline-flex items-center justify-center rounded-md font-heading uppercase tracking-wide font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-11 px-8 text-base esport-glow">
                    <i data-lucide="users" class="mr-2 h-5 w-5"></i>
                    Lihat Tim Roster
                </a>
                <a href="/"
                    class="inline-flex items-center justify-center rounded-md font-heading uppercase tracking-wide font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-esport-gold text-esport-gold bg-background hover:bg-esport-gold hover:text-esport-dark h-11 px-8 text-base">
                    <i data-lucide="trophy" class="mr-2 h-5 w-5"></i>
                    Prestasi Kami
                </a>
            </div>
        </div>
    </div>

    <!-- Bottom Gradient -->
    <div class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-background to-transparent"></div>
</section>
