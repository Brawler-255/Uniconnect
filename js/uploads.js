document.addEventListener("DOMContentLoaded", function () {

    document.querySelectorAll("input[type='file'][data-file-upload]")
        .forEach(function (input) {

            input.addEventListener("change", function () {

                const file = input.files[0];

                const outputId =
                    input.dataset.fileUpload;

                const output =
                    document.getElementById(outputId);

                if (!file || !output) {
                    return;
                }

                const maxSize =
                    Number(input.dataset.maxSize || 10) *
                    1024 *
                    1024;

                if (file.size > maxSize) {

                    alert(
                        "File is too large. Maximum allowed size is " +
                        input.dataset.maxSize +
                        " MB."
                    );

                    input.value = "";

                    output.textContent = "";

                    return;
                }

                output.textContent =
                    file.name +
                    " (" +
                    (file.size / 1024 / 1024).toFixed(2) +
                    " MB)";

            });

        });

});