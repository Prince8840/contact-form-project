function validateForm() {

    let name     = document.getElementById("name").value.trim();
    let email    = document.getElementById("email").value.trim();
    let mobile   = document.getElementById("mobile").value.trim();
    let subject  = document.getElementById("subject").value.trim();
    let message  = document.getElementById("message").value.trim();

    // Name
    if (name === "") {
        alert("⚠️ Please enter your full name");
        document.getElementById("name").focus();
        return false;
    }

    // Email
    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (email === "") {
        alert("⚠️ Please enter your email address");
        document.getElementById("email").focus();
        return false;
    } else if (!emailPattern.test(email)) {
        alert("⚠️ Please enter a valid email address");
        document.getElementById("email").focus();
        return false;
    }

    // Mobile (10 digits)
    let mobilePattern = /^[0-9]{10}$/;
    if (mobile === "") {
        alert("⚠️ Please enter your mobile number");
        document.getElementById("mobile").focus();
        return false;
    } else if (!mobilePattern.test(mobile)) {
        alert("⚠️ Mobile number must be 10 digits");
        document.getElementById("mobile").focus();
        return false;
    }

    // Subject
    if (subject === "") {
        alert("⚠️ Please enter subject");
        document.getElementById("subject").focus();
        return false;
    }

    // Message
    if (message === "") {
        alert("⚠️ Please write your message");
        document.getElementById("message").focus();
        return false;
    }

    // All validations passed
    return true;
}
