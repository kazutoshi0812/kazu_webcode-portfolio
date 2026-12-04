$(function () {
    const normalizeTel = function (value) {
        return String(value || "")
            .normalize("NFKC")
            .replace(/[‐－‒–—―−ーｰ﹣]/g, "-")
            .trim();
    };

    const normalizeTelField = function ($form) {
        const $tel = $form.find("#contact-tel, input[name='your-tel']").first();

        if (!$tel.length) {
            return;
        }

        $tel.val(normalizeTel($tel.val()));
    };

    const closeSelect = function ($select) {
        $select.removeClass("is-open");
        $select.find(".js-select-button").attr("aria-expanded", "false");
        $select.find(".js-select-list").attr("hidden", true);
    };

    const closeAll = function () {
        $(".js-select").each(function () {
            closeSelect($(this));
        });
    };

    const openSelect = function ($select) {
        closeAll();
        $select.addClass("is-open");
        $select.find(".js-select-button").attr("aria-expanded", "true");
        $select.find(".js-select-list").removeAttr("hidden");
    };

    const resetSelect = function ($select) {
        const placeholder = $select.attr("data-placeholder") || "お問い合わせ項目";

        closeSelect($select);
        $select.removeClass("is-error");
        $select.find(".js-select-option").removeClass("is-selected").attr("aria-selected", "false");
        $select.find(".js-select-label").text(placeholder);
        $select.find(".js-select-value").val("");
    };

    $(document).on("click", function (event) {
        if ($(event.target).closest(".js-select").length) {
            return;
        }

        closeAll();
    });

    $(document).on("click", ".js-select-button", function () {
        const $select = $(this).closest(".js-select");

        if ($select.hasClass("is-open")) {
            closeSelect($select);
            return;
        }

        openSelect($select);
    });

    $(document).on("click", ".js-select-option", function () {
        const $option = $(this);
        const $select = $option.closest(".js-select");
        const value = $option.attr("data-value");

        $select.find(".js-select-option").removeClass("is-selected").attr("aria-selected", "false");
        $option.addClass("is-selected").attr("aria-selected", "true");
        $select.find(".js-select-label").text($option.text());
        $select.find(".js-select-value").val(value).trigger("change");
        $select.removeClass("is-error");
        closeSelect($select);
        $select.find(".js-select-button").trigger("focus");
    });

    $(document).on("keydown", function (event) {
        if (event.key !== "Escape") {
            return;
        }

        const $opened = $(".js-select.is-open");

        if (!$opened.length) {
            return;
        }

        closeSelect($opened);
        $opened.find(".js-select-button").trigger("focus");
    });

    $(document).on("blur", "#contact-tel, input[name='your-tel']", function () {
        $(this).val(normalizeTel($(this).val()));
    });

    $(document).on("click", ".js-contact-submit", function (event) {
        const $form = $(this).closest(".js-contact-form");
        const $select = $form.find(".js-select");
        const value = $select.find(".js-select-value").val();

        normalizeTelField($form);

        if (value) {
            $select.removeClass("is-error");
            return;
        }

        event.preventDefault();
        $select.addClass("is-error");
        $select.find(".js-select-button").trigger("focus");
    });

    document.addEventListener("wpcf7invalid", function (event) {
        const form = event.target;

        if (!form || !form.classList || !form.classList.contains("js-contact-form")) {
            return;
        }

        const $select = $(form).find(".js-select");

        $select.toggleClass("is-error", !$select.find(".js-select-value").val());
    });

    document.addEventListener("wpcf7mailsent", function (event) {
        const form = event.target;

        if (!form || !form.classList || !form.classList.contains("js-contact-form")) {
            return;
        }

        if (window.kazuContact && window.kazuContact.thanksUrl) {
            window.location.assign(window.kazuContact.thanksUrl);
            return;
        }

        resetSelect($(form).find(".js-select"));
    });

    document.addEventListener("wpcf7reset", function (event) {
        const form = event.target;

        if (!form || !form.classList || !form.classList.contains("js-contact-form")) {
            return;
        }

        resetSelect($(form).find(".js-select"));
    });
});
