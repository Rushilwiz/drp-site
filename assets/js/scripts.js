/**
 * Debt Relief Project Theme Scripts
 */

document.addEventListener('DOMContentLoaded', function() {
    // Mobile Menu Toggle
    initMobileMenu();

    // Sponsor Carousel
    initSponsorCarousel();
    
    // FAQ Accordion
    initFaqAccordion();
    
    // Smooth Scroll for anchor links
    initSmoothScroll();
});

/**
 * Initialize Mobile Menu
 */
function initMobileMenu() {
    const toggleButton = document.querySelector('.mobile-menu-toggle');
    const mobileNav = document.querySelector('.mobile-nav');
    const menuIcon = document.querySelector('.menu-icon');
    const closeIcon = document.querySelector('.close-icon');
    
    if (!toggleButton || !mobileNav) return;
    
    toggleButton.addEventListener('click', function() {
        const isOpen = mobileNav.classList.contains('active');
        
        if (isOpen) {
            mobileNav.classList.remove('active');
            menuIcon.style.display = 'block';
            closeIcon.style.display = 'none';
            toggleButton.setAttribute('aria-expanded', 'false');
        } else {
            mobileNav.classList.add('active');
            menuIcon.style.display = 'none';
            closeIcon.style.display = 'block';
            toggleButton.setAttribute('aria-expanded', 'true');
        }
    });
    
    // Close menu when clicking on a link
    const mobileLinks = mobileNav.querySelectorAll('a');
    mobileLinks.forEach(function(link) {
        link.addEventListener('click', function() {
            mobileNav.classList.remove('active');
            menuIcon.style.display = 'block';
            closeIcon.style.display = 'none';
            toggleButton.setAttribute('aria-expanded', 'false');
        });
    });
}


/**
 * Initialize Sponsor Marquee
 *
 * Duplicates the sponsor group so the CSS marquee animation (-50% translate)
 * loops seamlessly, then activates the animation. Speed scales with content width.
 */
function initSponsorCarousel() {
    const track = document.querySelector('.sponsors-track');
    const group = track && track.querySelector('.sponsors-group');

    if (!track || !group) return;

    // Duplicate the group so the -50% translate creates a seamless loop
    const clone = group.cloneNode(true);
    clone.setAttribute('aria-hidden', 'true');
    track.appendChild(clone);

    const SPEED = 27; // px/s
    let x = 0;
    let groupWidth = 0;
    let paused = false;
    let lastTime = null;

    function tick(timestamp) {
        if (!paused) {
            const delta = lastTime === null ? 0 : (timestamp - lastTime) / 1000;
            x -= SPEED * delta;
            if (x <= -groupWidth) x += groupWidth; // seamless reset, no frame skip
            track.style.transform = `translate3d(${x}px, 0, 0)`;
        } else {
            lastTime = null; // reset so delta doesn't jump on resume
        }
        lastTime = paused ? null : timestamp;
        requestAnimationFrame(tick);
    }

    function start() {
        groupWidth = group.getBoundingClientRect().width;
        requestAnimationFrame(tick);
    }

    // Measure after all resources load — lazy images have 0 width at DOMContentLoaded.
    if (document.readyState === 'complete') {
        start();
    } else {
        window.addEventListener('load', start, { once: true });
    }

    // Pause on hover for accessibility / usability
    const wrapper = track.closest('.sponsors-track-wrapper');
    if (wrapper) {
        wrapper.addEventListener('mouseenter', () => { paused = true; });
        wrapper.addEventListener('mouseleave', () => { paused = false; });
    }
}

/**
 * Initialize FAQ Accordion
 */
function initFaqAccordion() {
    const faqItems = document.querySelectorAll('.faq-item');
    
    faqItems.forEach(function(item) {
        const question = item.querySelector('.faq-question');
        
        if (!question) return;
        
        question.addEventListener('click', function() {
            const isActive = item.classList.contains('active');
            
            // Close all other items
            faqItems.forEach(function(otherItem) {
                if (otherItem !== item) {
                    otherItem.classList.remove('active');
                    otherItem.querySelector('.faq-question').setAttribute('aria-expanded', 'false');
                }
            });
            
            // Toggle current item
            if (isActive) {
                item.classList.remove('active');
                question.setAttribute('aria-expanded', 'false');
            } else {
                item.classList.add('active');
                question.setAttribute('aria-expanded', 'true');
            }
        });
    });
}

/**
 * Initialize Smooth Scroll
 */
function initSmoothScroll() {
    const links = document.querySelectorAll('a[href^="#"]');
    
    links.forEach(function(link) {
        link.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            
            if (targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            
            if (targetElement) {
                e.preventDefault();
                
                const headerOffset = 80; // Account for fixed header
                const elementPosition = targetElement.getBoundingClientRect().top;
                const offsetPosition = elementPosition + window.pageYOffset - headerOffset;
                
                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });
}
