$(function () {
    const $items = $('[data-aos]');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (!$items.length) {
        return;
    }

    if (reduceMotion) {
        $items.addClass('aos-animate');
        return;
    }

    $('body').attr({
        'data-aos-easing': 'ease-out-cubic',
        'data-aos-duration': '800',
        'data-aos-delay': '0',
    });

    $items.addClass('aos-init');

    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            const $item = $(entry.target);

            if (entry.isIntersecting) {
                $item.addClass('aos-animate');
                return;
            }

            $item.removeClass('aos-animate');
        });
    });

    $items.each(function () {
        observer.observe(this);
    });
});
