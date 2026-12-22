document.addEventListener("DOMContentLoaded", function () {

    const tableBody = document.getElementById("internships-table-body");
    const messageBox = document.getElementById("internship-message");

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    ).content;

    function showMessage(message, success) {

        messageBox.textContent = message;
        messageBox.style.color = success ? "green" : "red";
    }

    // Handle Approve and Reject actions.
    tableBody.addEventListener("click", async function (event) {

        const button = event.target.closest(".review-internship-button");

        if (!button) {
            return;
        }

        const internshipId = button.dataset.internshipId;
        const status = button.dataset.status;

        const confirmed = window.confirm(
            "Are you sure you want to " + status + " this internship?"
        );

        if (!confirmed) {
            return;
        }

        const row = button.closest("tr");
        const actionCell = row.querySelector(".internship-action");
        const statusCell = row.querySelector(".internship-status");

        const buttons = actionCell.querySelectorAll("button");

        buttons.forEach(function (item) {
            item.disabled = true;
        });

        const formData = new URLSearchParams();

        formData.append("csrf_token", csrfToken);
        formData.append("internship_id", internshipId);
        formData.append("status", status);

        try {

            const response = await fetch("admin-internships-api.php", {

                method: "POST",

                headers: {
                    "Content-Type": "application/x-www-form-urlencoded",
                    "Accept": "application/json"
                },

                body: formData.toString()

            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || "Unable to review internship.");
            }

            statusCell.textContent = result.data.status;
            actionCell.textContent = "No action available";

            showMessage(result.message, true);

        } catch (error) {

            buttons.forEach(function (item) {
                item.disabled = false;
            });

            showMessage(error.message, false);
        }

    });

});