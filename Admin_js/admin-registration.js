const adminForm = document.getElementById("adminRegistrationForm");

if (adminForm) {
    const formMessage = document.getElementById("registrationMessage");
    const showPasswordBox = document.getElementById("show-password");

    const namePattern = /^[A-Za-z]+( [A-Za-z]+)*$/;
    const emailPattern = /^[^\s@]+@[^\s@]+\.[A-Za-z]{2,}$/;
    const digitsOnlyPattern = /^[0-9]+$/;
    const phonePattern = /^01[3-9][0-9]{8}$/;
    const securityCodePattern = /^[a-fA-F0-9]{32}$/;
    const staffIdPattern = /^[A-Za-z][A-Za-z0-9_]{3,19}$/;
    const postalCodePattern = /^[0-9]{4,6}$/;

    const strongPasswordPattern =
        /^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).{8,}$/;

    function getField(id) {
        return document.getElementById(id);
    }

    function getValue(id) {
        const field = getField(id);
        return field ? field.value.trim() : "";
    }

    function getErrorBox(id) {
        const camelName = id.replace(/-([a-z])/g, function (match, letter) {
            return letter.toUpperCase();
        });

        return getField(camelName + "Error");
    }

    function setError(id, message) {
        const field = getField(id);
        const errorBox = getErrorBox(id);

        if (errorBox) {
            errorBox.innerHTML = message;
        }

        if (!field) {
            return message === "";
        }

        if (message === "") {
            field.classList.remove("input-error");
            return true;
        }

        field.classList.add("input-error");
        return false;
    }

    function validateSecurityCode() {
        const code = getValue("security-code");

        if (code === "") {
            return setError("security-code", "Security code is required");
        }

        if (!securityCodePattern.test(code)) {
            return setError(
                "security-code",
                "Enter the valid 32-character hexadecimal invitation code"
            );
        }

        return setError("security-code", "");
    }

    function validateFullName() {
        const name = getValue("full-name");

        if (name === "") {
            return setError("full-name", "Name cannot be empty");
        }

        if (!namePattern.test(name)) {
            return setError("full-name", "Name should contain only letters");
        }

        return setError("full-name", "");
    }

    function validateStaffId() {
        const staffId = getValue("staff-id");

        if (staffId === "") {
            return setError("staff-id", "Staff ID is required");
        }

        if (!staffIdPattern.test(staffId)) {
            return setError(
                "staff-id",
                "Staff ID must start with a letter and contain 4 to 20 letters, numbers or underscores"
            );
        }

        return setError("staff-id", "");
    }

    function validateDateOfBirth() {
        const value = getValue("date-of-birth");

        if (value === "") {
            return setError("date-of-birth", "Date of birth is required");
        }

        const parts = value.split("-");

        if (parts.length !== 3) {
            return setError("date-of-birth", "Enter a valid date of birth");
        }

        const year = Number(parts[0]);
        const month = Number(parts[1]);
        const day = Number(parts[2]);

        const birthDate = new Date(year, month - 1, day);
        const today = new Date();

        if (
            birthDate.getFullYear() !== year ||
            birthDate.getMonth() !== month - 1 ||
            birthDate.getDate() !== day
        ) {
            return setError("date-of-birth", "Enter a valid date of birth");
        }

        if (birthDate > today) {
            return setError(
                "date-of-birth",
                "Date of birth cannot be in the future"
            );
        }

        let age = today.getFullYear() - birthDate.getFullYear();

        const monthDifference = today.getMonth() - birthDate.getMonth();

        if (
            monthDifference < 0 ||
            (monthDifference === 0 && today.getDate() < birthDate.getDate())
        ) {
            age--;
        }

        if (age < 18) {
            return setError(
                "date-of-birth",
                "You must be at least 18 years old to register as an administrator"
            );
        }

        return setError("date-of-birth", "");
    }

    function validatePhone() {
        const phone = getValue("phone");

        if (phone === "") {
            return setError("phone", "Phone number cannot be empty");
        }

        if (!digitsOnlyPattern.test(phone)) {
            return setError("phone", "Phone number should contain only digits");
        }

        if (!phonePattern.test(phone)) {
            return setError(
                "phone",
                "Enter a valid 11-digit phone number, for example 01XXXXXXXXX"
            );
        }

        return setError("phone", "");
    }

    function validateEmail() {
        const email = getValue("email");

        if (email === "") {
            return setError("email", "Email cannot be empty");
        }

        if (!emailPattern.test(email)) {
            return setError("email", "Enter a valid email address");
        }

        return setError("email", "");
    }

    function validateStreetAddress() {
        const street = getValue("street-address");

        if (street === "") {
            return setError("street-address", "Street address is required");
        }

        if (street.length < 10) {
            return setError(
                "street-address",
                "Street address must be at least 10 characters"
            );
        }

        return setError("street-address", "");
    }

    function validateCity() {
        const city = getValue("city");

        if (city === "") {
            return setError("city", "City is required");
        }

        if (!namePattern.test(city)) {
            return setError("city", "City should contain only letters");
        }

        return setError("city", "");
    }

    function validatePostalCode() {
        const postalCode = getValue("postal-code");

        if (postalCode === "") {
            return setError("postal-code", "Postal code is required");
        }

        if (!postalCodePattern.test(postalCode)) {
            return setError(
                "postal-code",
                "Postal code must be 4 to 6 digits"
            );
        }

        return setError("postal-code", "");
    }

    function validateRegion() {
        const region = getValue("region");

        if (region !== "" && !namePattern.test(region)) {
            return setError(
                "region",
                "State or region should contain only letters"
            );
        }

        return setError("region", "");
    }

    function validateCountry() {
        const country = getValue("country");

        if (country === "") {
            return setError("country", "Country is required");
        }

        if (!namePattern.test(country)) {
            return setError("country", "Country should contain only letters");
        }

        return setError("country", "");
    }

    function validateEmergencyName() {
        const name = getValue("emergency-name");

        if (name === "") {
            return setError(
                "emergency-name",
                "Contact name cannot be empty"
            );
        }

        if (!namePattern.test(name)) {
            return setError(
                "emergency-name",
                "Contact name should contain only letters"
            );
        }

        return setError("emergency-name", "");
    }

    function validateEmergencyRelationship() {
        const relationship = getValue("emergency-relationship");

        if (relationship === "") {
            return setError(
                "emergency-relationship",
                "Relationship is required"
            );
        }

        if (!namePattern.test(relationship)) {
            return setError(
                "emergency-relationship",
                "Relationship should contain only letters"
            );
        }

        return setError("emergency-relationship", "");
    }

    function validateEmergencyPhone() {
        const emergencyPhone = getValue("emergency-phone");
        const ownPhone = getValue("phone");

        if (emergencyPhone === "") {
            return setError(
                "emergency-phone",
                "Contact phone number cannot be empty"
            );
        }

        if (!digitsOnlyPattern.test(emergencyPhone)) {
            return setError(
                "emergency-phone",
                "Phone number should contain only digits"
            );
        }

        if (!phonePattern.test(emergencyPhone)) {
            return setError(
                "emergency-phone",
                "Enter a valid 11-digit phone number, for example 01XXXXXXXXX"
            );
        }

        if (emergencyPhone === ownPhone) {
            return setError(
                "emergency-phone",
                "Emergency contact number must be different from your own number"
            );
        }

        return setError("emergency-phone", "");
    }

    function validatePassword() {
        const password = getField("password").value;
        const staffId = getValue("staff-id").toLowerCase();

        if (password === "") {
            return setError("password", "Password cannot be empty");
        }

        if (!strongPasswordPattern.test(password)) {
            return setError(
                "password",
                "Use at least 8 characters with uppercase, lowercase, number and special character"
            );
        }

        if (staffId !== "" && password.toLowerCase().includes(staffId)) {
            return setError(
                "password",
                "Password must not contain your staff ID"
            );
        }

        return setError("password", "");
    }

    function validateConfirmPassword() {
        const password = getField("password").value;
        const confirmPassword = getField("confirm-password").value;

        if (confirmPassword === "") {
            return setError(
                "confirm-password",
                "Please confirm your password"
            );
        }

        if (password !== confirmPassword) {
            return setError(
                "confirm-password",
                "Passwords do not match"
            );
        }

        return setError("confirm-password", "");
    }

    function validateTerms() {
        if (!getField("agree-terms").checked) {
            return setError(
                "agree-terms",
                "You must agree before registering"
            );
        }

        return setError("agree-terms", "");
    }

    const validators = [
        { id: "security-code", check: validateSecurityCode },
        { id: "full-name", check: validateFullName },
        { id: "staff-id", check: validateStaffId },
        { id: "date-of-birth", check: validateDateOfBirth },
        { id: "phone", check: validatePhone },
        { id: "email", check: validateEmail },
        { id: "street-address", check: validateStreetAddress },
        { id: "city", check: validateCity },
        { id: "postal-code", check: validatePostalCode },
        { id: "region", check: validateRegion },
        { id: "country", check: validateCountry },
        { id: "emergency-name", check: validateEmergencyName },
        { id: "emergency-relationship", check: validateEmergencyRelationship },
        { id: "emergency-phone", check: validateEmergencyPhone },
        { id: "password", check: validatePassword },
        { id: "confirm-password", check: validateConfirmPassword },
        { id: "agree-terms", check: validateTerms }
    ];

    for (let i = 0; i < validators.length; i++) {
        const field = getField(validators[i].id);

        if (field) {
            field.addEventListener("input", validators[i].check);
            field.addEventListener("change", validators[i].check);
        }
    }

    getField("password").addEventListener("input", function () {
        if (getField("confirm-password").value !== "") {
            validateConfirmPassword();
        }
    });

    getField("phone").addEventListener("input", function () {
        if (getValue("emergency-phone") !== "") {
            validateEmergencyPhone();
        }
    });

    showPasswordBox.addEventListener("change", function () {
        const type = showPasswordBox.checked ? "text" : "password";

        getField("password").type = type;
        getField("confirm-password").type = type;
    });

    adminForm.addEventListener("reset", function () {
        for (let i = 0; i < validators.length; i++) {
            setError(validators[i].id, "");
        }

        formMessage.className = "form-message";
        formMessage.innerHTML = "";

        getField("password").type = "password";
        getField("confirm-password").type = "password";
    });

    adminForm.addEventListener("submit", function (event) {
        let allValid = true;

        for (let i = 0; i < validators.length; i++) {
            if (!validators[i].check()) {
                allValid = false;
            }
        }

        if (!allValid) {
            event.preventDefault();

            formMessage.className = "form-message form-message-error";
            formMessage.innerHTML =
                "Please correct the errors shown above and try again.";

            const firstError = document.querySelector(".input-error");

            if (firstError) {
                firstError.focus();
            }
        }
    });
}
