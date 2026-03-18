// Menu nav bar
document.addEventListener("DOMContentLoaded", function () {
    if (window.innerWidth > 992) {
        document.querySelectorAll('.navbar .dropdown').forEach(function (dropdown) {
            dropdown.addEventListener('mouseenter', function () {
                let menu = this.querySelector('.dropdown-menu');
                if (menu) {
                    menu.classList.add('show');
                }
            });
            dropdown.addEventListener('mouseleave', function () {
                let menu = this.querySelector('.dropdown-menu');
                if (menu) {
                    menu.classList.remove('show');
                }
            });
        });
    }
});





// Fixar sidebar
jQuery(document).ready(function ($) {
    // agora o $ funciona aqui dentro
    $('.leftSidebar, .sticky-sidebar').theiaStickySidebar({
        additionalMarginTop: 90
    });
});
