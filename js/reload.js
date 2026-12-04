const navigation = performance.getEntriesByType('navigation')[0];
const isReload = Boolean(navigation && navigation.type === 'reload');

const scrollToTop = function () {
    window.scrollTo(0, 0);
};

if (isReload && 'scrollRestoration' in history) {
    history.scrollRestoration = 'manual';
}

if (isReload) {
    scrollToTop();

    $(window).on('pageshow load', function () {
        window.setTimeout(scrollToTop, 0);
    });
}
