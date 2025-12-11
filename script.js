document.addEventListener('DOMContentLoaded', function() {
    const menuToggle = document.getElementById('menu-toggle');
    const sidebar = document.querySelector('.sidebar');
    const mainContent = document.querySelector('.main-content');
    const navLinks = document.querySelectorAll('.sidebar nav a[href^="#"]');
    const sections = document.querySelectorAll('main.main-content section');

    // --- Hamburger Menu Logic --- //
    function closeMenu() {
        sidebar.classList.remove('open');
        menuToggle.classList.remove('is-active');
        document.body.classList.remove('no-scroll');
    }

    if (menuToggle && sidebar) {
        menuToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            sidebar.classList.toggle('open');
            menuToggle.classList.toggle('is-active');
            document.body.classList.toggle('no-scroll');
        });
    }

    if (mainContent) {
        mainContent.addEventListener('click', closeMenu);
    }

    // --- Smooth Scroll & Scrollspy Logic --- //
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const targetSection = document.querySelector(targetId);

            if (targetSection) {
                // Smoothly scroll to the section
                targetSection.scrollIntoView({ behavior: 'smooth' });

                // Close menu on mobile after clicking a link
                if (window.innerWidth <= 992) {
                    closeMenu();
                }
            }
        });
    });

    // Scrollspy function to highlight nav link on scroll
    const activateNavLink = () => {
        let currentSectionId = '';
        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.clientHeight;
            // Check if section is in viewport (with a 150px offset)
            if (pageYOffset >= sectionTop - 150 && pageYOffset < sectionTop + sectionHeight - 150) {
                currentSectionId = section.getAttribute('id');
            }
        });

        navLinks.forEach(link => {
            link.classList.remove('active');
            // Check if the link's href matches the current section's ID
            if (link.getAttribute('href') === `#${currentSectionId}`) {
                link.classList.add('active');
            }
        });
    };

    window.addEventListener('scroll', activateNavLink);
    // Initial check on load
    activateNavLink();
});
