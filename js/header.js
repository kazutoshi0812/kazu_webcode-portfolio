$(function () {
    const $window = $(window);
    const $body = $('body');
    const $header = $('.js-header');
    const $drawerButton = $('.js-drawer-button');
    const $drawer = $('.js-drawer');
    const $overlay = $('.js-drawer-overlay');
    const drawerQuery = window.matchMedia('(max-width: 1200px)');

    const isDrawerOpen = function () {
        return $drawer.hasClass('is-open');
    };

    const toggleHeader = function () {
        if ($window.scrollTop() > 0 || isDrawerOpen()) {
            $header.addClass('is-active');
        } else {
            $header.removeClass('is-active');
        }
    };

    const syncDrawerA11y = function () {
        const hidden = drawerQuery.matches && !isDrawerOpen();

        if (hidden) {
            $drawer.attr({
                'aria-hidden': 'true',
                inert: '',
            });
            return;
        }

        $drawer.attr('aria-hidden', 'false').removeAttr('inert');
    };

    const openDrawer = function () {
        $drawerButton.addClass('is-open').attr({
            'aria-expanded': 'true',
            'aria-label': 'メニューを閉じる',
        });
        $drawer.addClass('is-open');
        $overlay.addClass('is-open');
        $body.addClass('is-drawer-open');
        syncDrawerA11y();
        toggleHeader();
    };

    const closeDrawer = function () {
        $drawerButton.removeClass('is-open').attr({
            'aria-expanded': 'false',
            'aria-label': 'メニューを開く',
        });
        $drawer.removeClass('is-open');
        $overlay.removeClass('is-open');
        $body.removeClass('is-drawer-open');
        syncDrawerA11y();
        toggleHeader();
    };

    let headerTicking = false;

    $window.on('scroll', function () {
        if (headerTicking) {
            return;
        }

        headerTicking = true;
        window.requestAnimationFrame(function () {
            toggleHeader();
            headerTicking = false;
        });
    });
    toggleHeader();
    syncDrawerA11y();

    $drawerButton.on('click', function () {
        if (isDrawerOpen()) {
            closeDrawer();
            return;
        }

        openDrawer();
    });

    $overlay.on('click', closeDrawer);
    $drawer.on('click', 'a', closeDrawer);

    $(document).on('keydown', function (event) {
        if (event.key === 'Escape' && isDrawerOpen()) {
            closeDrawer();
        }
    });

    drawerQuery.addEventListener('change', function (event) {
        if (!event.matches) {
            closeDrawer();
        }

        syncDrawerA11y();
    });
});
