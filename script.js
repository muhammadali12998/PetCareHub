document.addEventListener('DOMContentLoaded', function() {
    // Show loading animation on page load
    const pageLoader = document.getElementById('pageLoader');
    if (pageLoader) {
        // Hide page loader after content is loaded
        window.addEventListener('load', function() {
            setTimeout(() => {
                pageLoader.classList.add('hidden');
                setTimeout(() => {
                    pageLoader.style.display = 'none';
                }, 500);
            }, 1000);
        });
    }
    
    // Initialize Lenis after DOM is loaded
    const lenis = new Lenis({
        duration: 1.2,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        direction: 'vertical',
        gestureDirection: 'vertical',
        smooth: true,
        mouseMultiplier: 1,
        smoothTouch: false,
        touchMultiplier: 2,
        infinite: false,
    });

    // Listen for the scroll event
    lenis.on('scroll', (e) => {
        // Update ScrollTrigger
        ScrollTrigger.update();
    });

    // Use GSAP ticker for smooth animation
    gsap.ticker.add((time) => {
        lenis.raf(time * 1000);
    });

    gsap.ticker.lagSmoothing(0);
    // Register GSAP plugins
    gsap.registerPlugin(ScrollTrigger, TextPlugin);
    
    // Hide preloader after 2 seconds with smooth transition
    setTimeout(() => {
        const preloader = document.getElementById('preloader');
        if (preloader) {
            gsap.to(preloader, {
                opacity: 0,
                scale: 0.8,
                duration: 0.6,
                ease: "power2.inOut",
                onComplete: () => {
                    preloader.style.display = 'none';
                }
            });
        }
    }, 2000);
    
    // Initialize animations
    initializeAnimations();
    
    // Initialize additional animations after a short delay
    setTimeout(initAdditionalAnimations, 500);
    
    // Initialize product cards and care sections
    initializeProductCards();
    initializeCareSections();
});


// Initialize theme on page load
function initializeTheme() {
    const savedTheme = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-theme', savedTheme);
    
    const themeToggle = document.getElementById('themeToggle');
    if (themeToggle && savedTheme === 'dark') {
        themeToggle.classList.add('dark');
    }
}

    // Smooth navigation functionality removed

// Theme Toggle Function
function toggleTheme() {
    const currentTheme = document.documentElement.getAttribute('data-theme');
    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
    const themeToggle = document.getElementById('themeToggle');
    
    document.documentElement.setAttribute('data-theme', newTheme);
    localStorage.setItem('theme', newTheme);
    
    if (newTheme === 'dark') {
        themeToggle.classList.add('dark');
    } else {
        themeToggle.classList.remove('dark');
    }
}

// Initialize all GSAP animations
function initializeAnimations() {
    // 1. Hero Section Animation
    const heroTl = gsap.timeline({ defaults: { ease: "power3.out" } });
    
    // Animate hero elements with staggered delay
    heroTl.from('.hero-title, .hero-subtitle, .hero-buttons', {
        y: 50,
        opacity: 0,
        duration: 0.8,
        stagger: 0.2,
        ease: "back.out(1.2)"
    });

    // 2. Feature Cards Animation
    gsap.utils.toArray('.feature-card').forEach((card, i) => {
        gsap.from(card, {
            scrollTrigger: {
                trigger: card,
                start: "top 90%",
                toggleActions: "play none none none",
                once: true
            },
            y: 50,
            opacity: 0,
            duration: 0.6,
            delay: i * 0.15,
            ease: "back.out(1.2)"
        });
    });

    // 3. Product Cards Animation
    const productCards = gsap.utils.toArray('.product-card');
    productCards.forEach((card, i) => {
        gsap.from(card, {
            scrollTrigger: {
                trigger: card,
                start: "top 85%",
                toggleActions: "play none none none",
                once: true
            },
            scale: 0.9,
            opacity: 0,
            duration: 0.7,
            delay: i * 0.1,
            ease: "elastic.out(1, 0.5)"
        });
    });

    // 4. Button Hover Effects
    const buttons = document.querySelectorAll('.btn, .nav-link, .card, .service-box');
    buttons.forEach(button => {
        button.addEventListener('mouseenter', () => {
            gsap.to(button, { 
                scale: 1.03, 
                duration: 0.3,
                ease: "power2.out"
            });
        });
        button.addEventListener('mouseleave', () => {
            gsap.to(button, { 
                scale: 1, 
                duration: 0.3,
                ease: "power2.out"
            });
        });
    });

    // 5. Floating animation for CTA section
    gsap.to('.cta-content, .floating-element', {
        y: 10,
        duration: 2,
        repeat: -1,
        yoyo: true,
        ease: "sine.inOut"
    });

    // 6. Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            if (targetId === '#' || targetId === '') return;
            
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                e.preventDefault();
                gsap.to(window, {
                    duration: 1,
                    scrollTo: {
                        y: targetElement,
                        offsetY: 80
                    },
                    ease: "power2.inOut"
                });
            }
        });
    });

    // 7. Staggered animation for team members
    gsap.utils.toArray('.team-member, .testimonial').forEach((element, i) => {
        gsap.from(element, {
            scrollTrigger: {
                trigger: element,
                start: "top 90%",
                toggleActions: "play none none none",
                once: true
            },
            x: i % 2 === 0 ? -30 : 30,
            opacity: 0,
            duration: 0.7,
            delay: i * 0.15,
            ease: "power2.out"
        });
    });

    // 8. Section header animations
    gsap.utils.toArray('section h2.section-title').forEach((header, i) => {
        gsap.from(header, {
            scrollTrigger: {
                trigger: header,
                start: "top 90%",
                toggleActions: "play none none none",
                once: true
            },
            y: 50,
            opacity: 0,
            duration: 0.8,
            delay: i * 0.1,
            ease: "back.out(1.2)"
        });
    });

    // 9. Add subtle pulse to call-to-action buttons
    gsap.utils.toArray('.btn-primary, .btn-cta').forEach(btn => {
        gsap.to(btn, {
            scale: 1.05,
            duration: 1.5,
            repeat: -1,
            yoyo: true,
            ease: "sine.inOut"
        });
    });

    // 10. Image reveal animation
    gsap.utils.toArray('.reveal-img').forEach((img, i) => {
        gsap.from(img, {
            scrollTrigger: {
                trigger: img,
                start: "top 85%",
                toggleActions: "play none none none",
                once: true
            },
            scale: 0.9,
            opacity: 0,
            duration: 0.8,
            delay: i * 0.1,
            ease: "power2.out"
        });
    });

    // 11. Text reveal animation
    gsap.utils.toArray('.text-reveal').forEach((text, i) => {
        gsap.from(text, {
            scrollTrigger: {
                trigger: text,
                start: "top 85%",
                toggleActions: "play none none none",
                once: true
            },
            y: 30,
            opacity: 0,
            duration: 0.8,
            delay: i * 0.1,
            ease: "power2.out"
        });
    });

    // 12. Rotating logo animation
    const logo = document.querySelector('.navbar-brand');
    if (logo) {
        logo.addEventListener('mouseenter', () => {
            gsap.to(logo, {
                rotation: 360,
                duration: 0.8,
                ease: "back.out(1.7)"
            });
        });
    }

    // 13. Parallax effect for hero background
    const hero = document.querySelector('.hero-section');
    if (hero) {
        gsap.to(hero, {
            scrollTrigger: {
                trigger: hero,
                start: "top top",
                end: "bottom top",
                scrub: true
            },
            y: 100,
            ease: "none"
        });
    }

    // 14. Initialize other animations
    initAdditionalAnimations();
}

function initAdditionalAnimations() {
    // 4. Button Hover Effects
    const buttons = document.querySelectorAll('.btn, .nav-link, .card, .service-box');
    buttons.forEach(button => {
        button.addEventListener('mouseenter', () => {
            gsap.to(button, { 
                scale: 1.03, 
                duration: 0.3,
                ease: "power2.out"
            });
        });
        button.addEventListener('mouseleave', () => {
            gsap.to(button, { 
                scale: 1, 
                duration: 0.3,
                ease: "power2.out"
            });
        });
    });

    // 5. Floating animation for CTA section
    gsap.to('.cta-content, .floating-element', {
        y: 10,
        duration: 2,
        repeat: -1,
        yoyo: true,
        ease: "sine.inOut"
    });

    // 6. Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            if (targetId === '#' || targetId === '') return;
            
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                e.preventDefault();
                window.scrollTo({
                    top: targetElement.offsetTop - 80,
                    behavior: 'smooth'
                });
            }
        });
    });

    // 7. Staggered animation for team members
    gsap.utils.toArray('.team-member, .testimonial').forEach((element, i) => {
        gsap.from(element, {
            scrollTrigger: {
                trigger: element,
                start: "top 90%",
                toggleActions: "play none none none",
                once: true
            },
            x: i % 2 === 0 ? -30 : 30,
            opacity: 0,
            duration: 0.7,
            delay: i * 0.15,
            ease: "power2.out"
        });
    });

    // 8. Section header animations
    gsap.utils.toArray('section h2.section-title').forEach((header, i) => {
        gsap.from(header, {
            scrollTrigger: {
                trigger: header,
                start: "top 90%",
                toggleActions: "play none none none",
                once: true
            },
            y: 50,
            opacity: 0,
            duration: 0.8,
            delay: i * 0.1,
            ease: "back.out(1.2)"
        });
    });

    // 9. Add subtle pulse to call-to-action buttons
    gsap.utils.toArray('.btn-primary, .btn-cta').forEach(btn => {
        gsap.to(btn, {
            scale: 1.05,
            duration: 1.5,
            repeat: -1,
            yoyo: true,
            ease: "sine.inOut"
        });
    });

    // 10. Image reveal animation
    gsap.utils.toArray('.reveal-img').forEach((img, i) => {
        gsap.from(img, {
            scrollTrigger: {
                trigger: img,
                start: "top 85%",
                toggleActions: "play none none none",
                once: true
            },
            scale: 0.9,
            opacity: 0,
            duration: 0.8,
            delay: i * 0.1,
            ease: "power2.out"
        });
    });
    // Enhanced scroll animations - Disabled for products page
    gsap.utils.toArray('.fade-in').forEach((element, i) => {
        // Skip all animations for products page elements
        if (element.closest('#products')) {
            gsap.set(element, { opacity: 1, y: 0 });
            return;
        }
        
        // Reduced animation for other pages
        gsap.fromTo(element, 
            {
                opacity: 0,
                y: 20
            },
            {
                opacity: 1,
                y: 0,
                duration: 0.4,
                delay: i * 0.05,
                ease: "power2.out",
                scrollTrigger: {
                    trigger: element,
                    start: "top 90%",
                    toggleActions: "play none none none"
                }
            }
        );
    });

    // Animate statistics counters
    gsap.utils.toArray('.display-4').forEach(counter => {
        const target = counter.innerText;
        const numericValue = parseInt(target.replace(/[^\d]/g, ''));
        
        if (numericValue > 0) {
            gsap.fromTo(counter, 
                { innerText: 0 },
                {
                    innerText: numericValue,
                    duration: 2,
                    ease: "power2.out",
                    snap: { innerText: 1 },
                    scrollTrigger: {
                        trigger: counter,
                        start: "top 80%",
                        toggleActions: "play none none none"
                    },
                    onUpdate: function() {
                        const suffix = target.includes('K+') ? 'K+' : target.includes('+') ? '+' : '';
                        counter.innerText = Math.ceil(counter.innerText) + suffix;
                    }
                }
            );
        }
    });

    // Product card hover animations
    gsap.utils.toArray('.product-card').forEach(card => {
        card.addEventListener('mouseenter', () => {
            gsap.to(card, {
                y: -10,
                scale: 1.02,
                duration: 0.3,
                ease: "power2.out"
            });
        });

        card.addEventListener('mouseleave', () => {
            gsap.to(card, {
                y: 0,
                scale: 1,
                duration: 0.3,
                ease: "power2.out"
            });
        });
    });

    // Dashboard card stagger animation
    gsap.utils.toArray('.dashboard-card').forEach((card, i) => {
        gsap.fromTo(card,
            {
                opacity: 0,
                y: 30,
                scale: 0.95
            },
            {
                opacity: 1,
                y: 0,
                scale: 1,
                duration: 0.6,
                delay: i * 0.1,
                ease: "back.out(1.7)",
                scrollTrigger: {
                    trigger: card,
                    start: "top 90%",
                    toggleActions: "play none none none"
                }
            }
        );
    });

    // Testimonial cards animation
    gsap.utils.toArray('.testimonial-card').forEach((card, i) => {
        gsap.fromTo(card,
            {
                opacity: 0,
                rotationY: 45,
                transformOrigin: "center center"
            },
            {
                opacity: 1,
                rotationY: 0,
                duration: 0.8,
                delay: i * 0.2,
                ease: "power2.out",
                scrollTrigger: {
                    trigger: card,
                    start: "top 85%",
                    toggleActions: "play none none none"
                }
            }
        );
    });

    // Navigation bar scroll effect
    let lastScrollY = window.scrollY;
    window.addEventListener('scroll', () => {
        const navbar = document.querySelector('.navbar');
        if (window.scrollY > 100) {
            navbar.style.background = 'rgba(255, 255, 255, 0.95)';
            navbar.style.backdropFilter = 'blur(10px)';
            navbar.style.boxShadow = '0 2px 20px rgba(0, 0, 0, 0.1)';
        } else {
            navbar.style.background = 'var(--navbar-bg)';
            navbar.style.backdropFilter = 'none';
        }
        
        // Hide/show navbar on scroll
        if (window.scrollY > lastScrollY && window.scrollY > 200) {
            gsap.to(navbar, { y: -100, duration: 0.3 });
        } else {
            gsap.to(navbar, { y: 0, duration: 0.3 });
        }
        lastScrollY = window.scrollY;
    });

    // Advanced GSAP Animations - Hero Section with Particle Effect
    createParticleAnimation();
    
    // Morphing Text Animation for Hero Title
    morphingTextAnimation();
    
    // 3D Card Flip Animation for Services
    create3DCardFlips();
    
    // Magnetic Button Effects
    createMagneticButtons();
    
    // Floating Elements Animation
    createFloatingElements();
}

// Advanced Animation Functions

// 1. Particle Animation Background
function createParticleAnimation() {
    const heroSection = document.querySelector('.hero-section');
    if (!heroSection) return;
    
    // Create particle container
    const particleContainer = document.createElement('div');
    particleContainer.className = 'particle-container';
    particleContainer.style.cssText = `
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 1;
    `;
    heroSection.appendChild(particleContainer);
    
    // Create particles
    for (let i = 0; i < 50; i++) {
        const particle = document.createElement('div');
        particle.className = 'particle';
        particle.style.cssText = `
            position: absolute;
            width: 4px;
            height: 4px;
            background: linear-gradient(45deg, #6C63FF, #36D1DC);
            border-radius: 50%;
            opacity: 0.6;
        `;
        particleContainer.appendChild(particle);
        
        // Animate particles
        gsap.set(particle, {
            x: Math.random() * window.innerWidth,
            y: Math.random() * window.innerHeight,
            scale: Math.random() * 0.5 + 0.5
        });
        
        gsap.to(particle, {
            y: "-=100",
            x: "+=50",
            rotation: 360,
            duration: Math.random() * 10 + 5,
            repeat: -1,
            ease: "none",
            delay: Math.random() * 2
        });
        
        gsap.to(particle, {
            opacity: Math.random() * 0.5 + 0.3,
            scale: Math.random() * 0.8 + 0.2,
            duration: Math.random() * 3 + 2,
            repeat: -1,
            yoyo: true,
            ease: "power2.inOut"
        });
    }
}

// 2. Morphing Text Animation - Smoother
function morphingTextAnimation() {
    const heroTitle = document.querySelector('.hero-title');
    if (!heroTitle) return;
    
    const words = ['All-in-One Pet Care Solution', 'Your Pet\'s Best Friend', 'Complete Care Platform', 'All-in-One Pet Care Solution'];
    let currentIndex = 0;
    
    function morphText() {
        gsap.to(heroTitle, {
            duration: 0.3,
            scale: 0.95,
            opacity: 0.6,
            ease: "power2.inOut",
            onComplete: () => {
                currentIndex = (currentIndex + 1) % words.length;
                heroTitle.textContent = words[currentIndex];
                gsap.to(heroTitle, {
                    duration: 0.4,
                    scale: 1,
                    opacity: 1,
                    ease: "power2.out"
                });
            }
        });
    }
    
    setInterval(morphText, 5000);
}

// 3. 3D Card Flip Animation
function create3DCardFlips() {
    gsap.utils.toArray('.dashboard-card').forEach(card => {
        // Add 3D perspective
        card.style.transformStyle = 'preserve-3d';
        card.style.perspective = '1000px';
        
        card.addEventListener('mouseenter', () => {
            gsap.to(card, {
                rotationY: 10,
                rotationX: 5,
                z: 50,
                duration: 0.6,
                ease: "power2.out",
                transformOrigin: "center center"
            });
            
            // Animate card content
            const cardIcon = card.querySelector('.card-icon');
            if (cardIcon) {
                gsap.to(cardIcon, {
                    rotation: 360,
                    scale: 1.2,
                    duration: 0.8,
                    ease: "back.out(1.7)"
                });
            }
        });
        
        card.addEventListener('mouseleave', () => {
            gsap.to(card, {
                rotationY: 0,
                rotationX: 0,
                z: 0,
                duration: 0.6,
                ease: "power2.out"
            });
            
            const cardIcon = card.querySelector('.card-icon');
            if (cardIcon) {
                gsap.to(cardIcon, {
                    rotation: 0,
                    scale: 1,
                    duration: 0.6,
                    ease: "power2.out"
                });
            }
        });
    });
}

// 4. Magnetic Button Effects
function createMagneticButtons() {
    gsap.utils.toArray('.btn-primary, .btn-outline-primary').forEach(button => {
        button.addEventListener('mousemove', (e) => {
            const rect = button.getBoundingClientRect();
            const x = e.clientX - rect.left - rect.width / 2;
            const y = e.clientY - rect.top - rect.height / 2;
            
            gsap.to(button, {
                x: x * 0.3,
                y: y * 0.3,
                duration: 0.3,
                ease: "power2.out"
            });
            
            // Add ripple effect
            const ripple = document.createElement('span');
            ripple.style.cssText = `
                position: absolute;
                border-radius: 50%;
                background: rgba(255,255,255,0.3);
                transform: scale(0);
                animation: ripple 0.6s linear;
                left: ${e.clientX - rect.left}px;
                top: ${e.clientY - rect.top}px;
                width: 20px;
                height: 20px;
                margin-left: -10px;
                margin-top: -10px;
                pointer-events: none;
            `;
            button.appendChild(ripple);
            
            setTimeout(() => ripple.remove(), 600);
        });
        
        button.addEventListener('mouseleave', () => {
            gsap.to(button, {
                x: 0,
                y: 0,
                duration: 0.5,
                ease: "elastic.out(1, 0.3)"
            });
        });
    });
}

// 5. Floating Elements Animation
function createFloatingElements() {
    // Add floating icons around the page
    const floatingIcons = ['🐕', '🐱', '🐦', '🐠', '🐹', '❤️', '🏥', '🎾'];
    const body = document.body;
    
    floatingIcons.forEach((icon, i) => {
        const floatingElement = document.createElement('div');
        floatingElement.textContent = icon;
        floatingElement.style.cssText = `
            position: fixed;
            font-size: 24px;
            pointer-events: none;
            z-index: 1;
            opacity: 0.3;
        `;
        body.appendChild(floatingElement);
        
        gsap.set(floatingElement, {
            x: Math.random() * window.innerWidth,
            y: window.innerHeight + 50
        });
        
        gsap.to(floatingElement, {
            y: -100,
            x: `+=${Math.random() * 200 - 100}`,
            rotation: Math.random() * 360,
            duration: Math.random() * 15 + 10,
            repeat: -1,
            ease: "none",
            delay: i * 2
        });
        
        gsap.to(floatingElement, {
            scale: Math.random() * 0.5 + 0.5,
            opacity: Math.random() * 0.4 + 0.1,
            duration: Math.random() * 4 + 2,
            repeat: -1,
            yoyo: true,
            ease: "power2.inOut"
        });
    });

    // Animate slide-in-left elements
    gsap.utils.toArray('.slide-in-left').forEach(element => {
        gsap.to(element, {
            opacity: 1,
            x: 0,
            duration: 1,
            ease: "power2.out",
            scrollTrigger: {
                trigger: element,
                start: "top 85%",
                toggleActions: "play none none reverse"
            }
        });
    });

    // Animate slide-in-right elements
    gsap.utils.toArray('.slide-in-right').forEach(element => {
        gsap.to(element, {
            opacity: 1,
            x: 0,
            duration: 1,
            ease: "power2.out",
            scrollTrigger: {
                trigger: element,
                start: "top 85%",
                toggleActions: "play none none reverse"
            }
        });
    });

    // Animate scale-in elements
    gsap.utils.toArray('.scale-in').forEach(element => {
        gsap.to(element, {
            opacity: 1,
            scale: 1,
            duration: 0.8,
            ease: "back.out(1.7)",
            scrollTrigger: {
                trigger: element,
                start: "top 85%",
                toggleActions: "play none none reverse"
            }
        });
    });

    // Animate dashboard cards with stagger
    gsap.utils.toArray('.dashboard-card').forEach((card, index) => {
        gsap.to(card, {
            opacity: 1,
            y: 0,
            duration: 0.8,
            delay: index * 0.1,
            ease: "power2.out",
            scrollTrigger: {
                trigger: card,
                start: "top 85%",
                toggleActions: "play none none reverse"
            }
        });
    });

    // Animate product cards
    gsap.utils.toArray('.product-card').forEach((card, index) => {
        gsap.to(card, {
            opacity: 1,
            y: 0,
            duration: 0.8,
            delay: index * 0.1,
            ease: "power2.out",
            scrollTrigger: {
                trigger: card,
                start: "top 85%",
                toggleActions: "play none none reverse"
            }
        });
    });

    // Animate statistics counters
    gsap.utils.toArray('.stat-number').forEach(stat => {
        const finalValue = parseInt(stat.textContent);
        gsap.fromTo(stat, 
            { textContent: 0 },
            {
                textContent: finalValue,
                duration: 2,
                ease: "power2.out",
                snap: { textContent: 1 },
                scrollTrigger: {
                    trigger: stat,
                    start: "top 85%",
                    toggleActions: "play none none reverse"
                }
            }
        );
    });

    // Animate feature items
    gsap.utils.toArray('.feature-item').forEach((item, index) => {
        gsap.to(item, {
            opacity: 1,
            y: 0,
            duration: 0.8,
            delay: index * 0.2,
            ease: "power2.out",
            scrollTrigger: {
                trigger: item,
                start: "top 85%",
                toggleActions: "play none none reverse"
            }
        });
    });
}

// Initialize product cards with animation
function initializeProductCards() {
    const productCards = document.querySelectorAll('.product-card');
    if (productCards.length > 0) {
        gsap.to(productCards, {
            duration: 0.6,
            opacity: 1,
            y: 0,
            stagger: 0.1,
            ease: "power2.out",
            onComplete: () => {
                // After initial animation, set up hover effects
                productCards.forEach(card => {
                    card.addEventListener('mouseenter', () => {
                        gsap.to(card, {
                            duration: 0.3,
                            y: -5,
                            boxShadow: '0 10px 20px rgba(0,0,0,0.1)',
                            ease: 'power2.out'
                        });
                    });
                    
                    card.addEventListener('mouseleave', () => {
                        gsap.to(card, {
                            duration: 0.3,
                            y: 0,
                            boxShadow: '0 4px 6px rgba(0,0,0,0.1)',
                            ease: 'power2.out'
                        });
                    });
                });
            }
        });
    }
}

// Initialize care sections with animation
function initializeCareSections() {
    const careSections = document.querySelectorAll('.care-section');
    if (careSections.length > 0) {
        gsap.to(careSections, {
            duration: 0.6,
            opacity: 1,
            y: 0,
            stagger: 0.15,
            ease: "power2.out",
            onComplete: () => {
                careSections.forEach(section => {
                    section.classList.add('visible');
                });
            }
        });
    }
}

// Page navigation function
function showPage(pageId) {
    // Get all pages and the target page
    const pages = document.querySelectorAll('.page-container');
    const targetPage = document.getElementById(pageId);
    
    if (!targetPage) return;
    
    // Hide all pages except the target page
    pages.forEach(page => {
        if (page !== targetPage) {
            page.style.display = 'none';
            page.classList.remove('page-active');
        }
    });
    
    // Show the target page
    targetPage.style.display = 'block';
    targetPage.classList.add('page-active');
    window.scrollTo(0, 0);
    
    // Special handling for specific pages
    if (pageId === 'products') {
        filterProducts('all');
        // Ensure products are visible
        document.querySelectorAll('.product-card').forEach(card => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        });
    } else if (pageId === 'care-tips') {
        filterCareContent('all');
        // Ensure care tips are visible
        document.querySelectorAll('.care-section').forEach(section => {
            section.style.display = 'block';
            section.style.opacity = '1';
        });
    }
    
    // Update active navigation link
    document.querySelectorAll('.nav-link').forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('onclick')?.includes(`'${pageId}'`)) {
            link.classList.add('active');
        }
    });
}

// Product filtering functions
function filterProducts() {
    const searchTerm = document.getElementById('productSearch')?.value?.toLowerCase() || '';
    const categoryFilter = document.getElementById('categoryFilter')?.value || 'all';
    const petTypeFilter = document.getElementById('petTypeFilter')?.value || 'all';
    const productCards = document.querySelectorAll('.product-card');

    if (productCards.length === 0) return;

    let visibleCount = 0;
    productCards.forEach(card => {
        const productName = card.dataset.name?.toLowerCase() || '';
        const productCategory = card.dataset.category || '';
        const productPet = card.dataset.pet || '';

        const matchesSearch = productName.includes(searchTerm);
        const matchesCategory = categoryFilter === 'all' || productCategory === categoryFilter;
        const matchesPet = petTypeFilter === 'all' || productPet === petTypeFilter;

        if (matchesSearch && matchesCategory && matchesPet) {
            card.style.display = 'block';
            gsap.to(card, {duration: 0.3, opacity: 1, scale: 1});
            visibleCount++;
        } else {
            gsap.to(card, {
                duration: 0.3, 
                opacity: 0, 
                scale: 0.8, 
                onComplete: () => {
                    card.style.display = 'none';
                }
            });
        }
    });

    // Show no results message if no products match
    const noResults = document.getElementById('noResults');
    if (noResults) {
        noResults.style.display = visibleCount === 0 ? 'block' : 'none';
    }
}

function filterByCategory(category) {
    // Update active tab
    document.querySelectorAll('#categoryTabs .nav-link').forEach(tab => {
        tab.classList.remove('active');
    });
    document.querySelector(`[data-category="${category}"]`).classList.add('active');

    // Update category filter
    document.getElementById('categoryFilter').value = category;
    
    // Apply filter
    filterProducts();
}

function sortProducts() {
    const sortBy = document.getElementById('sortFilter').value;
    const productsGrid = document.getElementById('productsGrid');
    const productCards = Array.from(document.querySelectorAll('.product-card'));

    productCards.sort((a, b) => {
        switch(sortBy) {
            case 'name':
                return a.dataset.name.localeCompare(b.dataset.name);
            case 'price-low':
                return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
            case 'price-high':
                return parseFloat(b.dataset.price) - parseFloat(a.dataset.price);
            case 'rating':
                return parseFloat(b.dataset.rating) - parseFloat(a.dataset.rating);
            default:
                return 0;
        }
    });

    // Animate out and reorder
    gsap.to(productCards, {
        duration: 0.3,
        opacity: 0,
        y: 20,
        stagger: 0.05,
        onComplete: () => {
            productCards.forEach(card => productsGrid.appendChild(card));
            gsap.to(productCards, {
                duration: 0.5,
                opacity: 1,
                y: 0,
                stagger: 0.05,
                ease: "power2.out"
            });
        }
    });
}

function loadMoreProducts() {
    // Simulate loading more products
    const productsGrid = document.getElementById('productsGrid');
    const loadMoreBtn = document.querySelector('.btn-outline-primary');
    
    // Show loading state
    loadMoreBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Loading...';
    loadMoreBtn.disabled = true;

    setTimeout(() => {
        // Reset button
        loadMoreBtn.innerHTML = '<i class="fas fa-plus me-2"></i>Load More Products';
        loadMoreBtn.disabled = false;
        
        // Show success message
        const alert = document.createElement('div');
        alert.className = 'alert alert-info alert-dismissible fade show mt-3';
        alert.innerHTML = `
            <i class="fas fa-info-circle me-2"></i>
            More products loaded! Check out our latest additions.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        loadMoreBtn.parentNode.appendChild(alert);
        
        // Auto dismiss after 3 seconds
        setTimeout(() => {
            if (alert.parentNode) {
                alert.remove();
            }
        }, 3000);
    }, 1500);
}

// Care Tips filtering function
function filterCareContent(category) {
    // Update active tab
    const tabs = document.querySelectorAll('#careTabs .nav-link');
    if (tabs.length > 0) {
        tabs.forEach(tab => tab.classList.remove('active'));
        const activeTab = document.querySelector(`#careTabs [data-category="${category}"]`);
        if (activeTab) activeTab.classList.add('active');
    }

    // Show/hide care sections
    const careSections = document.querySelectorAll('.care-section');
    let hasVisibleSections = false;
    
    careSections.forEach(section => {
        const isMatch = category === 'all' || section.dataset.category === category;
        
        if (isMatch) {
            section.style.display = 'block';
            gsap.to(section, {
                duration: 0.5,
                opacity: 1,
                ease: "power2.out"
            });
            hasVisibleSections = true;
        } else {
            gsap.to(section, {
                duration: 0.3,
                opacity: 0,
                ease: "power2.in",
                onComplete: () => {
                    section.style.display = 'none';
                }
            });
        }
    });

    // Show no results message if no sections match
    const noResults = document.getElementById('noCareResults');
    if (noResults) {
        noResults.style.display = hasVisibleSections ? 'none' : 'block';
    }
}

// Price range filtering
function filterByPrice() {
    const minPrice = parseFloat(document.getElementById('minPrice').value) || 0;
    const maxPrice = parseFloat(document.getElementById('maxPrice').value) || 1000;
    const products = document.querySelectorAll('.product-card');
    
    products.forEach(product => {
        const priceElement = product.querySelector('.product-price');
        const price = parseFloat(priceElement.textContent.replace('$', ''));
        
        if (price >= minPrice && price <= maxPrice) {
            gsap.to(product, {
                opacity: 1,
                scale: 1,
                duration: 0.5,
                ease: "power2.out"
            });
            product.style.display = 'block';
        } else {
            gsap.to(product, {
                opacity: 0,
                scale: 0.8,
                duration: 0.3,
                ease: "power2.in",
                onComplete: () => {
                    product.style.display = 'none';
                }
            });
        }
    });
}

// Add to cart animation
function addToCart(button) {
    const card = button.closest('.product-card');
    const icon = button.querySelector('i') || button;
    
    // Create floating animation
    gsap.to(icon, {
        scale: 1.2,
        duration: 0.1,
        yoyo: true,
        repeat: 1,
        ease: "power2.inOut"
    });
    
    // Change button text temporarily
    const originalText = button.innerHTML;
    button.innerHTML = '<i class="fas fa-check"></i> Added!';
    button.classList.add('btn-success');
    button.classList.remove('btn-primary');
    
    setTimeout(() => {
        button.innerHTML = originalText;
        button.classList.remove('btn-success');
        button.classList.add('btn-primary');
    }, 2000);
}

// Smooth scroll for anchor links
function smoothScroll(target) {
    gsap.to(window, {
        duration: 1,
        scrollTo: target,
        ease: "power2.inOut"
    });
}

// Initialize tooltips and other Bootstrap components
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Bootstrap tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Initialize Bootstrap popovers
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
});

// Navbar scroll effect
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 100) {
        navbar.style.background = 'var(--navbar-bg)';
        navbar.style.backdropFilter = 'blur(10px)';
    } else {
        navbar.style.backdropFilter = 'none';
    }
});

// Form validation and submission
function validateForm(formId) {
    const form = document.getElementById(formId);
    const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.classList.add('is-invalid');
            isValid = false;
        } else {
            input.classList.remove('is-invalid');
            input.classList.add('is-valid');
        }
    });
    
    return isValid;
}

// Show success message
function showSuccessMessage(message) {
    const alert = document.createElement('div');
    alert.className = 'alert alert-success alert-dismissible fade show position-fixed';
    alert.style.top = '100px';
    alert.style.right = '20px';
    alert.style.zIndex = '9999';
    alert.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(alert);
    
    // Animate in
    gsap.fromTo(alert, 
        { opacity: 0, x: 100 },
        { opacity: 1, x: 0, duration: 0.5, ease: "power2.out" }
    );
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        gsap.to(alert, {
            opacity: 0,
            x: 100,
            duration: 0.5,
            ease: "power2.in",
            onComplete: () => alert.remove()
        });
    }, 5000);
}
