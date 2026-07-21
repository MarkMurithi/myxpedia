$(document).ready(function() {
    // Define DOM elements
    const usernamefield = $("#username"),
        firstnamefield = $("#firstname"),
        lastnamefield = $("#lastname"),
        passwordfield = $("#password"),
        confirmpasswordfield = $("#confirmpassword"),
        mobilefield = $("#mobile"),
        emailaddressfield = $("#emailaddress"),
        signupbutton = $("#signupuser"),
        clearbutton = $("#clearfields"),
        notifications = $("#notifications"),
        inputfields = $("input");

    // Clear notifications on input
    inputfields.on("input", function() {
        notifications.html("");
    });

    // Clear all fields
    clearbutton.on("click", function() {
        inputfields.val("");
        notifications.html("");
        usernamefield.focus();
    });

    // Sign up button click
    signupbutton.on("click", function() {
        const username = usernamefield.val().trim(),
            firstname = firstnamefield.val().trim(),
            lastname = lastnamefield.val().trim(),
            password = passwordfield.val(),
            confirmpassword = confirmpasswordfield.val(),
            mobile = mobilefield.val().trim(),
            emailaddress = emailaddressfield.val().trim();

        // Validate fields
        let errors = "";

        if (username === "") {
            errors = "Please provide a username";
            usernamefield.focus();
        } else if (firstname === "") {
            errors = "Please provide your first name";
            firstnamefield.focus();
        } else if (lastname === "") {
            errors = "Please provide your last name";
            lastnamefield.focus();
        } else if (password === "") {
            errors = "Please provide a password";
            passwordfield.focus();
        } else if (password.length < 6) {
            errors = "Password must be at least 6 characters";
            passwordfield.focus();
        } else if (password !== confirmpassword) {
            errors = "Password entries do not match";
            confirmpasswordfield.focus();
        } else if (emailaddress === "") {
            errors = "Please provide your email address";
            emailaddressfield.focus();
        }

        if (errors === "") {
            notifications.html("<div class='alert alert-info'>Processing. Please wait ...</div>");

            $.post(
                "controllers/useroperations.php",
                {
                    signupuser: true,
                    username: username,
                    firstname: firstname,
                    lastname: lastname,
                    password: password,
                    mobile: mobile,
                    emailaddress: emailaddress
                },
                function(data) {
                    if (isJSON(data)) {
                        data = JSON.parse(data);
                        if (data.status === "success") {
                            notifications.html("<div class='alert alert-success'>Account created successfully! Redirecting to login ...</div>");
                            setTimeout(function() {
                                window.location.href = "index.php";
                            }, 1500);
                        } else if (data.status === "exists") {
                            notifications.html("<div class='alert alert-warning'>Username already exists. Please choose another.</div>");
                            usernamefield.focus();
                        }
                    } else {
                        notifications.html("<div class='alert alert-danger'>Sorry, an error occurred: " + data + "</div>");
                    }
                }
            );
        } else {
            notifications.html("<div class='alert alert-danger'>" + errors + "</div>");
        }
    });
});

