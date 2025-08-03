/* ===== MENU SHOW/HIDE ===== */
const navMenu = document.getElementById('nav-menu'),
      navToggle = document.getElementById('nav-toggle'),
      navClose = document.getElementById('nav-close')

/* Menu show */
if(navToggle){
    navToggle.addEventListener('click', () =>{
        navMenu.classList.add('show-menu')
    })
}

/* Menu hidden */
if(navClose){
    navClose.addEventListener('click', () =>{
        navMenu.classList.remove('show-menu')
    })
}

/* ===== REMOVE MENU MOBILE ===== */
const navLink = document.querySelectorAll('.nav__link')

function linkAction(){
    const navMenu = document.getElementById('nav-menu')
    // When we click on each nav__link, we remove the show-menu class
    navMenu.classList.remove('show-menu')
}
navLink.forEach(n => n.addEventListener('click', linkAction))

/* ===== ACCORDION SKILLS ===== */
const skillsContent = document.getElementsByClassName('skills__content'),
      skillsHeader = document.querySelectorAll('.skills__header')

function toggleSkills(){
    let itemClass = this.parentNode.className

    for(i = 0; i < skillsContent.length; i++){
        skillsContent[i].className = 'skills__content skills__close'
    }
    if(itemClass === 'skills__content skills__close'){
        this.parentNode.className = 'skills__content skills__open'
    }
}

skillsHeader.forEach((el) =>{
    el.addEventListener('click', toggleSkills)
})

/* ===== QUALIFICATION TABS ===== */
const tabs = document.querySelectorAll('[data-target]'),
      tabContents = document.querySelectorAll('[data-content]')

tabs.forEach(tab =>{
    tab.addEventListener('click', () =>{
        const target = document.querySelector(tab.dataset.target)

        tabContents.forEach(tabContent =>{
            tabContent.classList.remove('qualification__active')
        })
        target.classList.add('qualification__active')

        tabs.forEach(tab =>{
            tab.classList.remove('qualification__active')
        })
        tab.classList.add('qualification__active')
    })
})

/* ===== PORTFOLIO SWIPER ===== */
let swiperPortfolio = new Swiper(".portfolio__container", {
    cssMode: true,
    loop: true,

    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    },
    pagination: {
        el: ".swiper-pagination",
        clickable: true,
    },
});

/* ===== TESTIMONIAL SWIPER ===== */
let swiperTestimonial = new Swiper(".testimonial__container", {
    loop: true,
    grabCursor: true,
    spaceBetween: 48,

    pagination: {
        el: ".swiper-pagination",
        clickable: true,
        dynamicBullets: true,
    },
    breakpoints:{
        568:{
            slidesPerView: 2,
        }
    }
});

/* ===== SCROLL SECTIONS ACTIVE LINK ===== */
const sections = document.querySelectorAll('section[id]')

function scrollActive(){
    const scrollY = window.pageYOffset

    sections.forEach(current =>{
        const sectionHeight = current.offsetHeight
        const sectionTop = current.offsetTop - 50;
        const sectionId = current.getAttribute('id')

        if(scrollY > sectionTop && scrollY <= sectionTop + sectionHeight){
            document.querySelector('.nav__menu a[href*=' + sectionId + ']').classList.add('active-link')
        }else{
            document.querySelector('.nav__menu a[href*=' + sectionId + ']').classList.remove('active-link')
        }
    })
}
window.addEventListener('scroll', scrollActive)

/* ===== CHANGE BACKGROUND HEADER ===== */ 
function scrollHeader(){
    const nav = document.getElementById('header')
    // When the scroll is greater than 200 viewport height, add the scroll-header class to the header tag
    if(this.scrollY >= 80) nav.classList.add('scroll-header'); else nav.classList.remove('scroll-header')
}
window.addEventListener('scroll', scrollHeader)

/* ===== SHOW SCROLL UP ===== */ 
function scrollUp(){
    const scrollUp = document.getElementById('scroll-up');
    // When the scroll is higher than 560 viewport height, add the show-scroll class to the a tag with the scroll-top class
    if(this.scrollY >= 560) scrollUp.classList.add('show-scroll'); else scrollUp.classList.remove('show-scroll')
}
window.addEventListener('scroll', scrollUp)

/* ===== DARK LIGHT THEME ===== */ 
const themeButton = document.getElementById('theme-button')
const darkTheme = 'dark-theme'
const iconTheme = 'uil-sun'

// Previously selected topic (if user selected)
const selectedTheme = localStorage.getItem('selected-theme')
const selectedIcon = localStorage.getItem('selected-icon')

// We obtain the current theme that the interface has by validating the dark-theme class
const getCurrentTheme = () => document.body.classList.contains(darkTheme) ? 'dark' : 'light'
const getCurrentIcon = () => themeButton.classList.contains(iconTheme) ? 'uil-moon' : 'uil-sun'

// We validate if the user previously chose a topic
if (selectedTheme) {
  // If the validation is fulfilled, we ask what the issue was to know if we activated or deactivated the dark
  document.body.classList[selectedTheme === 'dark' ? 'add' : 'remove'](darkTheme)
  themeButton.classList[selectedIcon === 'uil-moon' ? 'add' : 'remove'](iconTheme)
}

// Activate / deactivate the theme manually with the button
themeButton.addEventListener('click', () => {
    // Add or remove the dark / icon theme
    document.body.classList.toggle(darkTheme)
    themeButton.classList.toggle(iconTheme)
    // We save the theme and the current icon that the user chose
    localStorage.setItem('selected-theme', getCurrentTheme())
    localStorage.setItem('selected-icon', getCurrentIcon())
})

/* ===== CONTACT FORM ===== */
const contactForm = document.getElementById('contact-form')
const contactMessage = document.getElementById('contact-message')

const sendEmail = (e) => {
    e.preventDefault()
    
    // Get form data
    const formData = new FormData(contactForm)
    const name = formData.get('name')
    const email = formData.get('email')
    const message = formData.get('message')
    
    // Basic validation
    if (!name || !email || !message) {
        showMessage('Please fill in all fields', 'error')
        return
    }
    
    if (!isValidEmail(email)) {
        showMessage('Please enter a valid email address', 'error')
        return
    }
    
    // Simulate sending email (in real implementation, you would send to your backend)
    const button = contactForm.querySelector('button')
    const originalText = button.innerHTML
    
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...'
    button.disabled = true
    
    // Simulate API call
    setTimeout(() => {
        showMessage('Message sent successfully! Thank you for reaching out.', 'success')
        contactForm.reset()
        button.innerHTML = originalText
        button.disabled = false
    }, 2000)
}

const showMessage = (text, type) => {
    // Create message element if it doesn't exist
    let messageEl = document.getElementById('contact-message')
    if (!messageEl) {
        messageEl = document.createElement('div')
        messageEl.id = 'contact-message'
        messageEl.className = 'contact__message'
        contactForm.appendChild(messageEl)
    }
    
    messageEl.textContent = text
    messageEl.className = `contact__message contact__message--${type}`
    messageEl.style.display = 'block'
    
    // Hide message after 5 seconds
    setTimeout(() => {
        messageEl.style.display = 'none'
    }, 5000)
}

const isValidEmail = (email) => {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
    return emailRegex.test(email)
}

if (contactForm) {
    contactForm.addEventListener('submit', sendEmail)
}

/* ===== SMOOTH SCROLLING FOR ANCHOR LINKS ===== */
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            const headerOffset = 80;
            const elementPosition = target.getBoundingClientRect().top;
            const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

            window.scrollTo({
                top: offsetPosition,
                behavior: 'smooth'
            });
        }
    });
});

/* ===== TYPING ANIMATION ===== */
const typedTextSpan = document.querySelector('.home__subtitle');
const cursorSpan = document.querySelector('.cursor');

if (typedTextSpan) {
    const textArray = [
        'IT Student & Web Developer',
        'Problem Solver',
        'Software Engineer',
        'Creative Thinker'
    ];
    const typingDelay = 100;
    const erasingDelay = 50;
    const newTextDelay = 2000;
    let textArrayIndex = 0;
    let charIndex = 0;

    function type() {
        if (charIndex < textArray[textArrayIndex].length) {
            typedTextSpan.textContent += textArray[textArrayIndex].charAt(charIndex);
            charIndex++;
            setTimeout(type, typingDelay);
        } else {
            setTimeout(erase, newTextDelay);
        }
    }

    function erase() {
        if (charIndex > 0) {
            typedTextSpan.textContent = textArray[textArrayIndex].substring(0, charIndex - 1);
            charIndex--;
            setTimeout(erase, erasingDelay);
        } else {
            textArrayIndex++;
            if (textArrayIndex >= textArray.length) textArrayIndex = 0;
            setTimeout(type, typingDelay + 1100);
        }
    }

    // Start the typing animation after page load
    setTimeout(type, newTextDelay + 250);
}

/* ===== LAZY LOADING FOR IMAGES ===== */
const images = document.querySelectorAll('img[data-src]');

const imageObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const img = entry.target;
            img.src = img.dataset.src;
            img.classList.remove('lazy');
            imageObserver.unobserve(img);
        }
    });
}, {
    threshold: 0.1,
    rootMargin: '0px 0px 50px 0px'
});

images.forEach(img => {
    imageObserver.observe(img);
});

/* ===== SCROLL REVEAL ANIMATIONS ===== */
const sr = ScrollReveal({
    origin: 'top',
    distance: '60px',
    duration: 2000,
    delay: 200,
    reset: false
});

// Home animations
sr.reveal('.home__data', {delay: 400});
sr.reveal('.home__handle', {delay: 700});
sr.reveal('.home__social', {delay: 900, interval: 100});

// About animations
sr.reveal('.about__img', {origin: 'left'});
sr.reveal('.about__data', {origin: 'right'});

// Skills animations
sr.reveal('.skills__box', {interval: 100});

// Projects animations
sr.reveal('.projects__card', {interval: 200});

// Contact animations
sr.reveal('.contact__info', {origin: 'left'});
sr.reveal('.contact__form', {origin: 'right'});

// Footer animations
sr.reveal('.footer__container', {origin: 'bottom'});

/* ===== PERFORMANCE OPTIMIZATIONS ===== */
// Debounce function for scroll events
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Apply debounce to scroll functions
window.addEventListener('scroll', debounce(scrollActive, 10));
window.addEventListener('scroll', debounce(scrollHeader, 10));
window.addEventListener('scroll', debounce(scrollUp, 10));

/* ===== PRELOADER ===== */
window.addEventListener('load', () => {
    const preloader = document.querySelector('.preloader');
    if (preloader) {
        preloader.style.opacity = '0';
        setTimeout(() => {
            preloader.style.display = 'none';
        }, 500);
    }
});

/* ===== ERROR HANDLING ===== */
window.addEventListener('error', (e) => {
    console.error('An error occurred:', e.error);
});

/* ===== GITHUB DATA REFRESH ===== */
const refreshGitHubData = async () => {
    try {
        const response = await fetch('api/github.php?refresh=true');
        const data = await response.json();
        
        if (data.success) {
            // Update the page with new data
            location.reload();
        }
    } catch (error) {
        console.error('Failed to refresh GitHub data:', error);
    }
};

// Add refresh button functionality if exists
const refreshBtn = document.getElementById('refresh-github');
if (refreshBtn) {
    refreshBtn.addEventListener('click', refreshGitHubData);
}

/* ===== COPY TO CLIPBOARD ===== */
function copyToClipboard(text, element) {
    navigator.clipboard.writeText(text).then(() => {
        const originalText = element.textContent;
        element.textContent = 'Copied!';
        element.style.color = 'var(--first-color)';
        
        setTimeout(() => {
            element.textContent = originalText;
            element.style.color = '';
        }, 2000);
    }).catch(err => {
        console.error('Failed to copy text: ', err);
    });
}

// Add copy functionality to email links
document.querySelectorAll('[data-copy]').forEach(element => {
    element.addEventListener('click', (e) => {
        e.preventDefault();
        copyToClipboard(element.dataset.copy, element);
    });
});

console.log('Portfolio loaded successfully! 🚀');