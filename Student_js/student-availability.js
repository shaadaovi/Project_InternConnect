// Registration form: check username / university email / student ID with AJAX + JSON

function checkAvailability(inputId, field, messageId) {
    const input = document.getElementById(inputId);
    const message = document.getElementById(messageId);

    if (!input || !message) { return; }

    input.addEventListener("blur", function () {
        const value = input.value.trim();

        if (value === "") {
            message.textContent = "";
            return;
        }

        const params = new URLSearchParams({ field: field, value: value });

        fetch("../student-check-availability.php?" + params.toString())
            .then(function (response) { return response.json(); })
            .then(function (data) {
                message.textContent = data.message;
                message.style.color = data.available ? "#166534" : "#c0392b";
                message.style.fontSize = "13px";
            })
            .catch(function () {
                message.textContent = "";
            });
    });
}

checkAvailability("username", "username", "usernameAvailability");
checkAvailability("university-email", "email", "emailAvailability");
checkAvailability("student-id", "student-id", "studentIdAvailability");