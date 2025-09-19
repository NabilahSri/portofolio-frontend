const navbar = document.getElementById("navbar");
const hamburger = document.getElementById("hamburger");
const navMenu = document.getElementById("nav-menu");
const navLinks = document.querySelectorAll(".nav-link");

// Toggle mobile menu
hamburger.addEventListener("click", () => {
    navMenu.classList.toggle("active");
});

// Close mobile menu when clicking on a link
navLinks.forEach((link) => {
    link.addEventListener("click", () => {
        navMenu.classList.remove("active");
    });
});

// Navbar scroll effect
window.addEventListener("scroll", () => {
    if (window.scrollY > 50) {
        navbar.classList.add("scrolled");
    } else {
        navbar.classList.remove("scrolled");
    }

    // Active section highlighting
    let current = "";
    const sections = document.querySelectorAll("section");

    sections.forEach((section) => {
        const sectionTop = section.offsetTop;
        const sectionHeight = section.clientHeight;

        if (window.scrollY >= sectionTop - 200) {
            current = section.getAttribute("id");
        }
    });

    navLinks.forEach((link) => {
        link.classList.remove("active");
        if (link.getAttribute("href").substring(1) === current) {
            link.classList.add("active");
        } else if (current === "" && link.getAttribute("href") === "#") {
            link.classList.add("active");
        }
    });
});

// Create particles
function createParticles() {
    const container = document.getElementById("particles");
    const particleCount = 70;

    for (let i = 0; i < particleCount; i++) {
        const particle = document.createElement("div");
        particle.classList.add("particle");

        // Random size (make some larger)
        const size = Math.random() * 8 + 4;
        particle.style.width = `${size}px`;
        particle.style.height = `${size}px`;

        // Random position
        const posX = Math.random() * 100;
        const posY = Math.random() * 100;
        particle.style.left = `${posX}%`;
        particle.style.top = `${posY}%`;

        // Random opacity for better visibility
        particle.style.opacity = (Math.random() * 0.5 + 0.5).toFixed(2);

        // Brighter color
        particle.style.background = "rgba(255,255,255,0.9)";
        particle.style.boxShadow = "0 0 8px 2px rgba(255,255,255,0.7)";

        // Random animation duration
        const duration = Math.random() * 15 + 8;
        particle.style.animationDuration = `${duration}s`;

        // Random delay
        const delay = Math.random() * 5;
        particle.style.animationDelay = `${delay}s`;

        container.appendChild(particle);
    }
}

// Scroll to top button visibility
function toggleScrollButton() {
    const scrollButton = document.getElementById("scrollToTop");
    if (window.scrollY > 300) {
        scrollButton.classList.remove("opacity-0", "scale-0");
        scrollButton.classList.add("opacity-100", "scale-100");
    } else {
        scrollButton.classList.remove("opacity-100", "scale-100");
        scrollButton.classList.add("opacity-0", "scale-0");
    }
}

// Animate skill bars on scroll
function animateSkills() {
    const skillBars = document.querySelectorAll(".skill-progress");
    skillBars.forEach((bar) => {
        const width = bar.style.width;
        bar.style.width = "0";

        setTimeout(() => {
            bar.style.width = width;
        }, 500);
    });
}

// Initialize
document.addEventListener("DOMContentLoaded", function () {
    createParticles();
    toggleScrollButton();

    // Animate skills when about section is in view
    const aboutSection = document.getElementById("about");
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    animateSkills();
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.5 }
    );

    observer.observe(aboutSection);
});

window.addEventListener("scroll", toggleScrollButton);
