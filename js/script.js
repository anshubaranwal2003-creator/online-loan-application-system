document.addEventListener('DOMContentLoaded', function () {
    const feeRows = document.querySelectorAll('.status-label');
    if (feeRows) {
        feeRows.forEach(row => {
            if (row.textContent.includes('Pending')) {
                row.classList.add('status-pending');
            } else if (row.textContent.includes('Approved')) {
                row.classList.add('status-approved');
            } else if (row.textContent.includes('Rejected')) {
                row.classList.add('status-rejected');
            }
        });
    }

    const header = document.querySelector('.site-header');
    const toggle = document.querySelector('.nav-toggle');
    const navLinks = document.querySelector('.nav-links');

    const closeMobileNav = () => {
        if (header.classList.contains('nav-open')) {
            header.classList.remove('nav-open');
            toggle.setAttribute('aria-expanded', 'false');
        }
    };

    if (header && toggle && navLinks) {
        toggle.setAttribute('aria-expanded', 'false');
        toggle.addEventListener('click', function () {
            const isExpanded = toggle.getAttribute('aria-expanded') === 'true';
            header.classList.toggle('nav-open');
            toggle.setAttribute('aria-expanded', String(!isExpanded));
        });

        navLinks.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function () {
                if (window.innerWidth <= 760) {
                    closeMobileNav();
                }
            });
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 760) {
                closeMobileNav();
            }
        });
    }
});
