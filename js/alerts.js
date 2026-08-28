document.addEventListener("DOMContentLoaded", function () {

    /*
    |--------------------------------------------------------------------------
    | Close alert manually
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll(".alert-close").forEach(function (button) {

        button.addEventListener("click", function () {

            const alert = button.closest(".alert");

            if (alert) {
                alert.remove();
            }

        });

    });


    /*
    |--------------------------------------------------------------------------
    | Automatically hide alerts
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll(".js-alert").forEach(function (alert) {

        const duration =
            parseInt(alert.dataset.duration || "5000");

        setTimeout(function () {

            alert.classList.add("alert-hide");

            setTimeout(function () {

                if (alert.parentNode) {
                    alert.remove();
                }

            }, 300);

        }, duration);

    });

});