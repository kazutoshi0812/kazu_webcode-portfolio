$(function () {
    const $items = $(".js-faq-item");

    $items.on("click", ".js-faq-button", function () {
        const $item = $(this).closest(".js-faq-item");
        const $button = $(this);
        const willOpen = !$item.hasClass("is-open");

        $items.removeClass("is-open");
        $items.find(".js-faq-button").attr("aria-expanded", "false");
        $items.find(".js-faq-panel").attr("aria-hidden", "true");

        if (!willOpen) {
            return;
        }

        $item.addClass("is-open");
        $button.attr("aria-expanded", "true");
        $item.find(".js-faq-panel").attr("aria-hidden", "false");
    });
});
