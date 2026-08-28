document.addEventListener("DOMContentLoaded", function () {

    document.querySelectorAll("form[data-validate]").forEach(function (form) {

        form.addEventListener("submit", function (event) {

            let valid = true;

            const requiredFields =
                form.querySelectorAll("[required]");

            requiredFields.forEach(function (field) {

                if (!field.value.trim()) {

                    field.classList.add("input-error");

                    valid = false;

                } else {

                    field.classList.remove("input-error");

                }

            });


            /*
            |--------------------------------------------------------------------------
            | Email validation
            |--------------------------------------------------------------------------
            */

            form.querySelectorAll('input[type="email"]').forEach(function (field) {

                if (
                    field.value &&
                    !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value)
                ) {

                    field.classList.add("input-error");

                    valid = false;

                }

            });


            if (!valid) {

                event.preventDefault();

                const firstError =
                    form.querySelector(".input-error");

                if (firstError) {
                    firstError.focus();
                }

            }

        });


        form.querySelectorAll("input, select, textarea")
            .forEach(function (field) {

                field.addEventListener("input", function () {
                    field.classList.remove("input-error");
                });

            });

    });

});