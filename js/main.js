// Main Menu

document.addEventListener('DOMContentLoaded', function () {
    const burgerMenu = document.querySelector('.burger-menu');
    const closeButton = document.querySelector('.burger-menu-close');
    const menu = document.querySelector('.menu');

    if (!burgerMenu || !menu) {
        return;
    }

    function setMenuOpen(open) {
        menu.classList.toggle('open', open);
        burgerMenu.setAttribute('aria-expanded', open ? 'true' : 'false');

        // Fokus ins Menü bzw. zurück zum Burger-Icon, damit Tastaturnutzer nicht im Leeren landen
        if (open) {
            (closeButton || menu.querySelector('a')).focus();
        } else if (menu.contains(document.activeElement)) {
            burgerMenu.focus();
        }
    }

    burgerMenu.addEventListener('click', function () {
        setMenuOpen(!menu.classList.contains('open'));
    });

    if (closeButton) {
        closeButton.addEventListener('click', function () {
            setMenuOpen(false);
        });
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && menu.classList.contains('open')) {
            setMenuOpen(false);
        }
    });

    // Untermenüs per Klick auf- und zuklappen
    menu.querySelectorAll('.menu-item-has-children > a, .page_item_has_children > a').forEach(function (link) {
        link.addEventListener('click', function (e) {
            const item = link.parentElement;
            if (!item.classList.contains('open')) {
                e.preventDefault();
                item.classList.add('open');
            }
        });
    });
});
