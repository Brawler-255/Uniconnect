document.addEventListener("DOMContentLoaded", function () {

    /*
    |--------------------------------------------------------------------------
    | Password show/hide
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll("[data-password-toggle]").forEach(function (button) {

        button.addEventListener("click", function () {

            const targetId = button.dataset.passwordToggle;

            const input = document.getElementById(targetId);

            if (!input) {
                return;
            }

            if (input.type === "password") {

                input.type = "text";

                button.textContent = "Hide";

            } else {

                input.type = "password";

                button.textContent = "Show";

            }

        });

    });


    /*
    |--------------------------------------------------------------------------
    | Password strength
    |--------------------------------------------------------------------------
    */

    const password = document.querySelector("#password");
    const strength = document.querySelector("#passwordStrength");

    if (password && strength) {

        password.addEventListener("input", function () {

            const value = password.value;

            let score = 0;

            if (value.length >= 8) score++;
            if (/[A-Z]/.test(value)) score++;
            if (/[a-z]/.test(value)) score++;
            if (/[0-9]/.test(value)) score++;
            if (/[^A-Za-z0-9]/.test(value)) score++;

            if (score <= 2) {

                strength.textContent = "Weak";

            } else if (score === 3 || score === 4) {

                strength.textContent = "Medium";

            } else {

                strength.textContent = "Strong";

            }

        });

    }


    /*
    |--------------------------------------------------------------------------
    | Confirm password
    |--------------------------------------------------------------------------
    */

    const confirmPassword =
        document.querySelector("#confirm_password");

    if (password && confirmPassword) {

        confirmPassword.addEventListener("input", function () {

            if (confirmPassword.value !== password.value) {

                confirmPassword.setCustomValidity(
                    "Passwords do not match."
                );

            } else {

                confirmPassword.setCustomValidity("");

            }

        });

    }


    /*
    |--------------------------------------------------------------------------
    | Login loading state
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll("form[data-login-form]").forEach(function (form) {

        form.addEventListener("submit", function () {

            const button =
                form.querySelector('button[type="submit"]');

            if (!button) {
                return;
            }

            button.disabled = true;

            button.dataset.originalText = button.innerHTML;

            button.innerHTML = "Signing in...";

        });

    });

});