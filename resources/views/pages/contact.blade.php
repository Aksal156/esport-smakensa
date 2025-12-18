@extends('layouts.app')

@section('title', 'Kontak - E-Sport SMAKENSA')

@section('meta')
    <meta name="description"
        content="Hubungi tim e-sport SMAKENSA. Informasi kontak, lokasi sekolah, dan formulir untuk pertanyaan atau kerjasama.">
@endsection

@section('content')
    <section class="py-16 md:py-24 bg-gradient-to-b from-background to-secondary/20">
        <div class="container mx-auto px-4">
            <!-- Header -->
            <div class="text-center mb-16">
                <h1 class="font-heading text-4xl md:text-5xl font-bold uppercase tracking-tight mb-4">
                    HUBUNGI <span class="text-primary">KAMI</span>
                </h1>
                <p class="text-muted-foreground max-w-2xl mx-auto">
                    Punya pertanyaan atau ingin berkolaborasi dengan tim e-sport SMAKENSA?
                    Jangan ragu untuk menghubungi kami melalui berbagai cara di bawah ini.
                </p>
                <div class="esport-divider w-32 mx-auto mt-6"></div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Left Column - Contact Info & Map -->
                <div class="space-y-8">
                    <!-- Contact Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div
                            class="sharp-card bg-card border border-border p-6 hover:border-primary/50 transition-all duration-300">
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-12 h-12 rounded-lg bg-primary/10 flex items-center justify-center">
                                    <i data-lucide="map-pin" class="h-6 w-6 text-primary"></i>
                                </div>
                                <div>
                                    <h3 class="font-heading font-bold uppercase tracking-wide">Lokasi</h3>
                                    <p class="text-sm text-muted-foreground">Alamat Sekolah</p>
                                </div>
                            </div>
                            <p class="text-foreground">
                                Jl. HOS Cokroaminoto No. 110, Kademangan, Bondowoso 68217.
                            </p>
                        </div>

                        <div
                            class="sharp-card bg-card border border-border p-6 hover:border-primary/50 transition-all duration-300">
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-12 h-12 rounded-lg bg-primary/10 flex items-center justify-center">
                                    <i data-lucide="phone" class="h-6 w-6 text-primary"></i>
                                </div>
                                <div>
                                    <h3 class="font-heading font-bold uppercase tracking-wide">Telepon</h3>
                                    <p class="text-sm text-muted-foreground">Hubungi Kami</p>
                                </div>
                            </div>
                            <p class="text-foreground">
                                <a href="tel:+62315678901" class="hover:text-primary transition-colors">
                                    (031) 5678-901
                                </a><br>
                                <span class="text-sm text-muted-foreground">Senin - Jumat, 07:00 - 16:00</span>
                            </p>
                        </div>

                        <div
                            class="sharp-card bg-card border border-border p-6 hover:border-primary/50 transition-all duration-300">
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-12 h-12 rounded-lg bg-primary/10 flex items-center justify-center">
                                    <i data-lucide="mail" class="h-6 w-6 text-primary"></i>
                                </div>
                                <div>
                                    <h3 class="font-heading font-bold uppercase tracking-wide">Email</h3>
                                    <p class="text-sm text-muted-foreground">Kirim Pesan</p>
                                </div>
                            </div>
                            <p class="text-foreground">
                                <a href="mailto:esport@smakensa.sch.id" class="hover:text-primary transition-colors">
                                    esport@smakensa.sch.id
                                </a><br>
                                <a href="mailto:info@smakensa.sch.id" class="hover:text-primary transition-colors text-sm">
                                    info@smakensa.sch.id
                                </a>
                            </p>
                        </div>

                        <div
                            class="sharp-card bg-card border border-border p-6 hover:border-primary/50 transition-all duration-300">
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-12 h-12 rounded-lg bg-primary/10 flex items-center justify-center">
                                    <i data-lucide="clock" class="h-6 w-6 text-primary"></i>
                                </div>
                                <div>
                                    <h3 class="font-heading font-bold uppercase tracking-wide">Jam Latihan</h3>
                                    <p class="text-sm text-muted-foreground">Tim E-Sport</p>
                                </div>
                            </div>
                            <p class="text-foreground">
                                Senin & Rabu: 15:00 - 18:00<br>
                                Sabtu: 09:00 - 12:00
                            </p>
                        </div>
                    </div>

                    <!-- Map -->
                    <div class="sharp-card hover:border-primary/50 transition-all duration-300 bg-card border border-border p-6">
                        <h3 class="font-heading font-bold uppercase tracking-wide mb-4">Lokasi Sekolah</h3>
                        <div class="relative rounded-lg overflow-hidden border border-border">
                            <!-- Map Placeholder - In production, replace with actual map embed -->
                            <div
                                class="h-[350px] bg-gradient-to-br from-gray-900 to-gray-800 flex flex-col items-center justify-center text-white">
                                <i data-lucide="map" class="h-12 w-12 mb-4 text-primary"></i>
                                <p class="font-medium">Peta Lokasi SMAKENSA</p>
                                <p class="text-sm text-gray-400 mt-2">Jl. HOS Cokroaminoto No. 110, Kademangan, Bondowoso
                                    68217.</p>
                            </div>
                            <div class="absolute bottom-4 right-4">
                                <a href="https://maps.google.com/?q=SMKN 1 Bondowoso" target="_blank"
                                    class="px-4 py-2 bg-primary text-primary-foreground text-sm font-medium rounded-md hover:bg-primary/90 transition-colors inline-flex items-center gap-2">
                                    <i data-lucide="navigation" class="h-4 w-4"></i>
                                    Buka di Google Maps
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Contact Form -->
                <div
                    class="sharp-card hover:border-primary/50 transition-all duration-300 bg-card border border-border p-6 md:p-8">
                    <h3 class="font-heading text-2xl font-bold uppercase tracking-wide mb-2">
                        KIRIM <span class="text-primary">PESAN</span>
                    </h3>
                    <p class="text-muted-foreground mb-8">
                        Isi formulir di bawah ini untuk mengirim pesan kepada tim e-sport SMAKENSA.
                    </p>

                    <form id="contactForm" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium mb-2">Nama Lengkap</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i data-lucide="user" class="h-5 w-5 text-muted-foreground"></i>
                                    </div>
                                    <input type="text" id="name" name="name" required
                                        class="w-full pl-10 pr-4 py-3 bg-background border border-border rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all"
                                        placeholder="Masukkan nama lengkap">
                                </div>
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium mb-2">Email</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i data-lucide="mail" class="h-5 w-5 text-muted-foreground"></i>
                                    </div>
                                    <input type="email" id="email" name="email" required
                                        class="w-full pl-10 pr-4 py-3 bg-background border border-border rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all"
                                        placeholder="email@contoh.com">
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="subject" class="block text-sm font-medium mb-2">Subjek</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i data-lucide="message-square" class="h-5 w-5 text-muted-foreground"></i>
                                </div>
                                <input type="text" id="subject" name="subject" required
                                    class="w-full pl-10 pr-4 py-3 bg-background border border-border rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all"
                                    placeholder="Subjek pesan">
                            </div>
                        </div>

                        <div>
                            <label for="category" class="block text-sm font-medium mb-2">Kategori</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i data-lucide="folder" class="h-5 w-5 text-muted-foreground"></i>
                                </div>
                                <select id="category" name="category"
                                    class="w-full pl-10 pr-4 py-3 bg-background border border-border rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all appearance-none">
                                    <option value="">Pilih kategori</option>
                                    <option value="pertanyaan">Pertanyaan Umum</option>
                                    <option value="pendaftaran">Pendaftaran Tim</option>
                                    <option value="sponsorship">Sponsorship & Kerjasama</option>
                                    <option value="turnamen">Info Turnamen</option>
                                    <option value="lainnya">Lainnya</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <i data-lucide="chevron-down" class="h-5 w-5 text-muted-foreground"></i>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium mb-2">Pesan</label>
                            <div class="relative">
                                <div class="absolute top-3 left-3 flex items-start pointer-events-none">
                                    <i data-lucide="edit" class="h-5 w-5 text-muted-foreground"></i>
                                </div>
                                <textarea id="message" name="message" rows="6" required
                                    class="w-full pl-10 pr-4 py-3 bg-background border border-border rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all resize-none"
                                    placeholder="Tulis pesan Anda di sini..."></textarea>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <button type="submit"
                                class="px-8 py-3 bg-primary text-primary-foreground font-medium rounded-lg hover:bg-primary/90 transition-colors inline-flex items-center gap-2 esport-button">
                                <i data-lucide="send" class="h-4 w-4"></i>
                                Kirim Pesan
                            </button>
                            <button type="reset"
                                class="px-8 py-3 border border-border font-medium rounded-lg hover:bg-secondary transition-colors">
                                Reset Form
                            </button>
                        </div>

                        <div class="text-sm text-muted-foreground">
                            <p>Kami akan membalas pesan Anda dalam waktu 1-2 hari kerja.</p>
                        </div>
                    </form>

                    <!-- Success Message (Hidden by default) -->
                    <div id="successMessage"
                        class="hidden mt-6 p-4 bg-green-500/10 border border-green-500/20 rounded-lg">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-green-500/20 flex items-center justify-center">
                                <i data-lucide="check-circle" class="h-5 w-5 text-green-500"></i>
                            </div>
                            <div>
                                <h4 class="font-medium text-green-600">Pesan Terkirim!</h4>
                                <p class="text-sm text-green-500/80">Terima kasih telah menghubungi kami. Kami akan segera
                                    membalas pesan Anda.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FAQ Section -->
            <div class="mt-24">
                <div class="text-center mb-12">
                    <h2 class="font-heading text-3xl font-bold uppercase tracking-tight mb-4">
                        PERTANYAAN <span class="text-primary">UMUM</span>
                    </h2>
                    <p class="text-muted-foreground max-w-2xl mx-auto">
                        Temukan jawaban untuk pertanyaan yang sering diajukan tentang tim e-sport SMAKENSA.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="sharp-card bg-card border border-border p-6">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center flex-shrink-0">
                                <i data-lucide="users" class="h-5 w-5 text-primary"></i>
                            </div>
                            <div>
                                <h4 class="font-heading font-bold uppercase tracking-wide mb-2">Bagaimana cara bergabung
                                    dengan tim e-sport?</h4>
                                <p class="text-muted-foreground text-sm">
                                    Calon anggota harus mengikuti seleksi yang diadakan setiap awal semester. Persyaratan
                                    meliputi skill minimum Mythic untuk ML, Diamond untuk Valorant, dan nilai akademik yang
                                    baik.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="sharp-card bg-card border border-border p-6">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center flex-shrink-0">
                                <i data-lucide="calendar" class="h-5 w-5 text-primary"></i>
                            </div>
                            <div>
                                <h4 class="font-heading font-bold uppercase tracking-wide mb-2">Kapan jadwal latihan tim?
                                </h4>
                                <p class="text-muted-foreground text-sm">
                                    Latihan rutin diadakan setiap Senin & Rabu (15:00-18:00) dan Sabtu (09:00-12:00) di lab
                                    komputer sekolah. Latihan tambahan biasanya diadakan sebelum turnamen penting.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="sharp-card bg-card border border-border p-6">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center flex-shrink-0">
                                <i data-lucide="trophy" class="h-5 w-5 text-primary"></i>
                            </div>
                            <div>
                                <h4 class="font-heading font-bold uppercase tracking-wide mb-2">Apakah ada persyaratan
                                    akademik untuk bergabung?</h4>
                                <p class="text-muted-foreground text-sm">
                                    Ya, semua anggota tim harus menjaga nilai akademik dengan rata-rata minimal 75. Anggota
                                    dengan nilai di bawah standar akan diberikan waktu khusus untuk memperbaiki nilai
                                    sebelum dapat kembali berlatih.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="sharp-card bg-card border border-border p-6">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center flex-shrink-0">
                                <i data-lucide="handshake" class="h-5 w-5 text-primary"></i>
                            </div>
                            <div>
                                <h4 class="font-heading font-bold uppercase tracking-wide mb-2">Bagaimana untuk sponsor
                                    atau kerjasama?</h4>
                                <p class="text-muted-foreground text-sm">
                                    Untuk sponsor dan kerjasama, silakan hubungi melalui email esport@smakensa.sch.id dengan
                                    subjek "Sponsorship". Tim marketing kami akan menghubungi Anda untuk diskusi lebih
                                    lanjut.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const contactForm = document.getElementById('contactForm');
                const successMessage = document.getElementById('successMessage');

                contactForm.addEventListener('submit', function(e) {
                    e.preventDefault();

                    // Simulasi pengiriman form
                    setTimeout(() => {
                        // Reset form
                        contactForm.reset();

                        // Show success message
                        successMessage.classList.remove('hidden');
                        successMessage.classList.add('animate-fade-in');

                        // Hide success message after 5 seconds
                        setTimeout(() => {
                            successMessage.classList.add('hidden');
                            successMessage.classList.remove('animate-fade-in');
                        }, 5000);
                    }, 1000);
                });

                // Add animation to form inputs on focus
                const inputs = contactForm.querySelectorAll('input, textarea, select');
                inputs.forEach(input => {
                    input.addEventListener('focus', function() {
                        this.parentElement.classList.add('ring-2', 'ring-primary/20');
                    });

                    input.addEventListener('blur', function() {
                        this.parentElement.classList.remove('ring-2', 'ring-primary/20');
                    });
                });
            });
        </script>
    @endpush
@endsection

@push('styles')
    <style>
        .animate-fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .esport-button {
            position: relative;
            overflow: hidden;
        }

        .esport-button::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .esport-button:hover::after {
            left: 100%;
        }
    </style>
@endpush
