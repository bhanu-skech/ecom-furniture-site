document.addEventListener("DOMContentLoaded", function () {
    const searchDelay = 1000;

    document.querySelectorAll("[data-live-search]").forEach(function (form) {
        const input = form.querySelector('input[type="search"], input[name="search"]');
        let timer = null;

        if (!input) {
            return;
        }

        input.addEventListener("input", function () {
            clearTimeout(timer);

            timer = setTimeout(function () {
                form.submit();
            }, searchDelay);
        });
    });
});
