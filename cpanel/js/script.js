// Mobile menu toggle
const mobileMenuButton = document.getElementById('mobileMenuButton');
const closeMenu = document.getElementById('closeMenu');
const mobileMenu = document.getElementById('mobileMenu');
const overlay = document.createElement('div');
overlay.className = 'overlay';
document.body.appendChild(overlay);

mobileMenuButton.addEventListener('click', () => {
    mobileMenu.classList.add('show');
    overlay.classList.add('show');
});

closeMenu.addEventListener('click', () => {
    mobileMenu.classList.remove('show');
    overlay.classList.remove('show');
});

overlay.addEventListener('click', () => {
    mobileMenu.classList.remove('show');
    overlay.classList.remove('show');
});

// Bottom nav active link
const bottomNavItems = document.querySelectorAll('.bottom-nav .nav-item');
bottomNavItems.forEach(item => {
    item.addEventListener('click', (e) => {
        if (!e.currentTarget.classList.contains('active')) {
            bottomNavItems.forEach(i => i.classList.remove('active'));
            e.currentTarget.classList.add('active');
        }
    });
});




