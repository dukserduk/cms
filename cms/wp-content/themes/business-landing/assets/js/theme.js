document.addEventListener('DOMContentLoaded', function () {
    var toggle = document.querySelector('.nav-toggle');
    var navigation = document.querySelector('.site-navigation');
    var year = document.getElementById('current-year');

    if (year) {
        year.textContent = String(new Date().getFullYear());
    }

    if (!toggle || !navigation) {
        return;
    }

    toggle.addEventListener('click', function () {
        var isOpen = navigation.classList.toggle('is-open');
        toggle.setAttribute('aria-expanded', String(isOpen));
    });
});
