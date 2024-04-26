$(document).ready(() => {
    //! show and hide button
    const showPassword = () => {
        const ShowPassWordBtn = $("#show-password");

        ShowPassWordBtn.click(() => {
            const passwordInput = $("#cust_password");
            if (passwordInput.attr("type") === "password") {
                passwordInput.attr("type", "text");
                ShowPassWordBtn.removeClass("show");
                ShowPassWordBtn.addClass("hide");
            } else {
                passwordInput.attr("type", "password");
                ShowPassWordBtn.removeClass("hide");
                ShowPassWordBtn.addClass("show");
            }
        });
    };

    $(".check_privacy_aggrement").change(function () {
        var agreeChecked = $(".check_privacy_aggrement").is(":checked");

        if (agreeChecked) {
            $("#createAccountBtn").prop("disabled", false);
        } else {
            $("#createAccountBtn").prop("disabled", true);
        }
    });
    $("#createAccountBtn").prop("disabled", true);

    // function calls
    showPassword();
});
