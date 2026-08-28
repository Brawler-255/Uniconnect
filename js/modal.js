document.addEventListener("DOMContentLoaded", function () {

    const openButtons = document.querySelectorAll("[data-modal-open]");
    const closeButtons = document.querySelectorAll("[data-modal-close]");

    openButtons.forEach(function (button) {

        button.addEventListener("click", function () {

            const modalId = button.getAttribute("data-modal-open");

            const modal = document.getElementById(modalId);

            if (modal) {
                modal.classList.add("active");
                document.body.style.overflow = "hidden";
            }

        });

    });


    closeButtons.forEach(function (button) {

        button.addEventListener("click", function () {

            const modal = button.closest(".modal");

            if (modal) {
                modal.classList.remove("active");
                document.body.style.overflow = "";
            }

        });

    });


    document.querySelectorAll(".modal").forEach(function (modal) {

        modal.addEventListener("click", function (event) {

            if (event.target === modal) {

                modal.classList.remove("active");

                document.body.style.overflow = "";

            }

        });

    });


    document.addEventListener("keydown", function (event) {

        if (event.key === "Escape") {

            document.querySelectorAll(".modal.active").forEach(function (modal) {

                modal.classList.remove("active");

            });

            document.body.style.overflow = "";

        }

    });

});