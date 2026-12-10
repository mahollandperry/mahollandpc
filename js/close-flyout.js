const closeBtn = document.querySelector('.close-flyout');
if (closeBtn) {
    closeBtn.addEventListener('click', function () {
        const nav = document.getElementById('navbarResponsive');
        if (nav) nav.classList.remove('show');
    });
}