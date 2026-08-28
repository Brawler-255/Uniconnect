document.addEventListener("DOMContentLoaded", function () {

    /*
    |--------------------------------------------------------------------------
    | Mobile sidebar
    |--------------------------------------------------------------------------
    */

    const sidebarToggle = document.querySelector("[data-sidebar-toggle]");
    const sidebar = document.querySelector(".sidebar");

    if (sidebarToggle && sidebar) {

        sidebarToggle.addEventListener("click", function () {
            sidebar.classList.toggle("open");
        });

    }


    /*
    |--------------------------------------------------------------------------
    | Confirm buttons
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll("[data-confirm]").forEach(function (button) {

        button.addEventListener("click", function (event) {

            const message =
                button.dataset.confirm ||
                "Are you sure you want to continue?";

            if (!confirm(message)) {
                event.preventDefault();
            }

        });

    });


    /*
    |--------------------------------------------------------------------------
    | Auto hide alerts
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll(".js-alert").forEach(function (alert) {

        setTimeout(function () {

            alert.style.opacity = "0";

            setTimeout(function () {
                alert.remove();
            }, 300);

        }, 5000);

    });


    /*
    |--------------------------------------------------------------------------
    | Prevent double form submission
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll("form[data-prevent-double]").forEach(function (form) {

        form.addEventListener("submit", function () {

            const submitButton =
                form.querySelector('button[type="submit"]');

            if (!submitButton) {
                return;
            }

            if (form.dataset.submitted === "true") {
                return;
            }

            form.dataset.submitted = "true";

            submitButton.disabled = true;

            const originalText = submitButton.innerHTML;

            submitButton.innerHTML = "Processing...";

            setTimeout(function () {

                if (document.body.contains(submitButton)) {
                    submitButton.disabled = false;
                    submitButton.innerHTML = originalText;
                    form.dataset.submitted = "false";
                }

            }, 10000);

        });

    });


    /*
    |--------------------------------------------------------------------------
    | Character counters
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll("[data-counter]").forEach(function (field) {

        const counter = document.querySelector(
            field.dataset.counter
        );

        if (!counter) {
            return;
        }

        function updateCounter() {

            counter.textContent =
                field.value.length +
                " / " +
                field.maxLength;

        }

        field.addEventListener("input", updateCounter);

        updateCounter();

    });

});