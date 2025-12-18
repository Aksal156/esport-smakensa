<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'E-Sport SMAKENSA')</title>

<!-- Alpine.js -->
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

<!-- Tailwind CSS CDN -->
<script src="https://cdn.tailwindcss.com"></script>

<!-- Tailwind Config Script -->
<script>
    tailwind.config = {
        darkMode: ["class"],
        theme: {
            container: {
                center: true,
                padding: "2rem",
                screens: {
                    "2xl": "1400px",
                },
            },
            extend: {
                fontFamily: {
                    heading: ["Oswald", "sans-serif"],
                    body: ["Poppins", "sans-serif"],
                },
                colors: {
                    border: "hsl(var(--border))",
                    input: "hsl(var(--input))",
                    ring: "hsl(var(--ring))",
                    background: "hsl(var(--background))",
                    foreground: "hsl(var(--foreground))",
                    primary: {
                        DEFAULT: "hsl(var(--primary))",
                        foreground: "hsl(var(--primary-foreground))",
                    },
                    secondary: {
                        DEFAULT: "hsl(var(--secondary))",
                        foreground: "hsl(var(--secondary-foreground))",
                    },
                    destructive: {
                        DEFAULT: "hsl(var(--destructive))",
                        foreground: "hsl(var(--destructive-foreground))",
                    },
                    muted: {
                        DEFAULT: "hsl(var(--muted))",
                        foreground: "hsl(var(--muted-foreground))",
                    },
                    accent: {
                        DEFAULT: "hsl(var(--accent))",
                        foreground: "hsl(var(--accent-foreground))",
                    },
                    popover: {
                        DEFAULT: "hsl(var(--popover))",
                        foreground: "hsl(var(--popover-foreground))",
                    },
                    card: {
                        DEFAULT: "hsl(var(--card))",
                        foreground: "hsl(var(--card-foreground))",
                    },
                    esport: {
                        navy: "hsl(var(--esport-navy))",
                        purple: "hsl(var(--esport-purple))",
                        crimson: "hsl(var(--esport-crimson))",
                        gold: "hsl(var(--esport-gold))",
                        dark: "hsl(var(--esport-dark))",
                    },
                },
                borderRadius: {
                    lg: "var(--radius)",
                    md: "calc(var(--radius) - 2px)",
                    sm: "calc(var(--radius) - 4px)",
                },
                keyframes: {
                    "accordion-down": {
                        from: {
                            height: "0"
                        },
                        to: {
                            height: "var(--radix-accordion-content-height)"
                        },
                    },
                    "accordion-up": {
                        from: {
                            height: "var(--radix-accordion-content-height)"
                        },
                        to: {
                            height: "0"
                        },
                    },
                    "fade-in": {
                        "0%": {
                            opacity: "0",
                            transform: "translateY(10px)"
                        },
                        "100%": {
                            opacity: "1",
                            transform: "translateY(0)"
                        },
                    },
                    "scale-in": {
                        "0%": {
                            transform: "scale(0.95)",
                            opacity: "0"
                        },
                        "100%": {
                            transform: "scale(1)",
                            opacity: "1"
                        },
                    },
                },
                animation: {
                    "accordion-down": "accordion-down 0.2s ease-out",
                    "accordion-up": "accordion-up 0.2s ease-out",
                    "fade-in": "fade-in 0.5s ease-out",
                    "scale-in": "scale-in 0.3s ease-out",
                },
            },
        },
        plugins: [],
    }
</script>

<!-- Fonts -->
<link
    href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap"
    rel="stylesheet">

<!-- Custom CSS -->
<link href="{{ asset('css/app.css') }}" rel="stylesheet">

<!-- Lucide Icons CDN -->
<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
