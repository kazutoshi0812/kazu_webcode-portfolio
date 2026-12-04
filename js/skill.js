$(function () {
    const $buttons = $(".js-skill-button");
    const $cards = $(".js-skill-card");
    const $flip = $(".js-skill-flip");
    const flipMs = 200;
    const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    let isFlipping = false;

    const showSkill = function (skill) {
        $cards.removeClass("is-active");
        $cards.filter('[data-skill="' + skill + '"]').addClass("is-active");
    };

    $buttons.on("click", function () {
        const $button = $(this);
        const skill = String($button.attr("data-skill"));

        if ($button.hasClass("is-active") || isFlipping) {
            return;
        }

        $buttons.removeClass("is-active").attr("aria-pressed", "false");
        $button.addClass("is-active").attr("aria-pressed", "true");

        if (reduceMotion || !$flip.length) {
            showSkill(skill);
            return;
        }

        isFlipping = true;
        $flip.addClass("is-edge");

        window.setTimeout(function () {
            showSkill(skill);
            $flip.addClass("is-prep").removeClass("is-edge");
            $flip[0].offsetHeight;
            $flip.removeClass("is-prep");

            window.setTimeout(function () {
                isFlipping = false;
            }, flipMs);
        }, flipMs);
    });
});
