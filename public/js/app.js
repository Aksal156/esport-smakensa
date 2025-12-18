// Initialize Lucide Icons
document.addEventListener("DOMContentLoaded", function () {
    // Initialize Lucide icons
    if (typeof lucide !== "undefined") {
        lucide.createIcons();
    }

    // Initialize mobile menu toggle
    initMobileMenu();

    // Initialize smooth scroll for anchor links
    initSmoothScroll();

    // Initialize active link highlighting
    initActiveLinks();
});

// Mobile menu toggle function
function initMobileMenu() {
    const mobileMenuButton = document.querySelector(
        '[aria-label="Toggle menu"]'
    );
    const mobileMenu = document.getElementById("mobile-menu");

    if (mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener("click", function () {
            if (mobileMenu.classList.contains("hidden")) {
                mobileMenu.classList.remove("hidden");
                mobileMenu.classList.add("block");
                // Change icon to X
                const icon = mobileMenuButton.querySelector("[data-lucide]");
                if (icon) {
                    icon.setAttribute("data-lucide", "x");
                    if (typeof lucide !== "undefined") {
                        lucide.createIcons();
                    }
                }
            } else {
                mobileMenu.classList.remove("block");
                mobileMenu.classList.add("hidden");
                // Change icon back to menu
                const icon = mobileMenuButton.querySelector("[data-lucide]");
                if (icon) {
                    icon.setAttribute("data-lucide", "menu");
                    if (typeof lucide !== "undefined") {
                        lucide.createIcons();
                    }
                }
            }
        });

        // Close menu when clicking on a link
        const mobileLinks = mobileMenu.querySelectorAll("a");
        mobileLinks.forEach((link) => {
            link.addEventListener("click", function () {
                mobileMenu.classList.remove("block");
                mobileMenu.classList.add("hidden");
                // Change icon back to menu
                const icon = mobileMenuButton.querySelector("[data-lucide]");
                if (icon) {
                    icon.setAttribute("data-lucide", "menu");
                    if (typeof lucide !== "undefined") {
                        lucide.createIcons();
                    }
                }
            });
        });
    }
}

// Smooth scroll for anchor links
function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener("click", function (e) {
            const href = this.getAttribute("href");

            // Only prevent default for anchor links that aren't external
            if (href.startsWith("#") && href.length > 1) {
                e.preventDefault();

                const targetId = href.substring(1);
                const targetElement = document.getElementById(targetId);

                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80, // Adjust for header height
                        behavior: "smooth",
                    });
                }
            }
        });
    });
}

// Active link highlighting
function initActiveLinks() {
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll("nav a");

    navLinks.forEach((link) => {
        const href = link.getAttribute("href");

        if (href === "/" && currentPath === "/") {
            link.classList.add("text-primary");
            link.classList.remove("text-muted-foreground");
        } else if (href !== "/" && currentPath.startsWith(href)) {
            link.classList.add("text-primary");
            link.classList.remove("text-muted-foreground");
        }
    });
}

// Helper function to toggle classes
function toggleClasses(element, classesToAdd, classesToRemove) {
    if (element) {
        element.classList.remove(...classesToRemove);
        element.classList.add(...classesToAdd);
    }
}

// Export functions for use in other scripts (if using modules)
if (typeof module !== "undefined" && module.exports) {
    module.exports = {
        initMobileMenu,
        initSmoothScroll,
        initActiveLinks,
        toggleClasses,
    };
}
