$(document).ready(function () {

    $("#loginForm").on("submit", function (event) {
        event.preventDefault(); // prevent page reload

        const email = $("#email").val().trim();
        const password = $("#password").val().trim();

        if (email === "admin@df.com" && password === "admin") {
            // Show success message (optional)
            toastr.success("Login Successful!");

            // Navigate to index.html
            setTimeout(() => {
                localStorage.setItem("authenticated", "true");
                window.location.href = "index.html";
            }, 1000);

        } else {
            // Show error message
            toastr.error("Invalid username or password");
        }
    });

});
