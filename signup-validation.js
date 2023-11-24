function check() {
    var input = document.getElementById("signpass").value;

    if (input === '') {
        document.getElementById("set").style.display = "none";
        return false;
    } else {
        document.getElementById("set").style.display = "block";
    }

    var isValid = true;

    if (input.length >= 5) {
        document.getElementById("check0").style.color = "#FED586";
    } else {
        document.getElementById("check0").style.color = "red";
        isValid = false;
    }

    if (input.length <= 10) {
        document.getElementById("check1").style.color = "#FED586";
    } else {
        document.getElementById("check1").style.color = "red";
        isValid = false;
    }

    if (input.match(/[0-9]/i)) {
        document.getElementById("check2").style.color = "#FED586";
    } else {
        document.getElementById("check2").style.color = "red";
        isValid = false;
    }

    if (input.match(/[^A-Za-z0-9-' ']/i)) {
        document.getElementById("check3").style.color = "#FED586";
    } else {
        document.getElementById("check3").style.color = "red";
        isValid = false;
    }

    if (input.match(' ')) {
        document.getElementById("check4").style.color = "red";
        isValid = false;
    } else {
        document.getElementById("check4").style.color = "#FED586";
    }

    return isValid;
}

document.addEventListener("DOMContentLoaded", function() {
    document.getElementById("signupForm").addEventListener("submit", function (event) {
        if (!check()) {
            alert('Your password does not meet the requirements');
            event.preventDefault();
        } else {
            // Password meets the requirements, allow form submission
        }
    });
});

