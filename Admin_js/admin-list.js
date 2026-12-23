
document.addEventListener("DOMContentLoaded", function () {

    const searchForm = document.getElementById("admin-search-form");
    const searchInput = document.getElementById("admin-search");
    const clearButton = document.getElementById("clear-admin-search");
    const tableBody = document.getElementById("admins-table-body");
    const messageBox = document.getElementById("admin-ajax-message");

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    ).content;

    const currentAdminId = document.querySelector(
        'meta[name="current-admin-id"]'
    ).content;

    let searchTimer = null;

    function showMessage(message, success) {
        messageBox.textContent = message;
        messageBox.style.color = success ? "green" : "red";
    }

    function createCell(value, className) {
        const cell = document.createElement("td");
        cell.textContent = value ?? "";

        if (className) {
            cell.className = className;
        }

        return cell;
    }

    function createAdminRow(admin) {

        const row = document.createElement("tr");
        row.dataset.userId = admin.user_id;

        row.appendChild(createCell(admin.admin_id));
        row.appendChild(createCell(admin.full_name));
        row.appendChild(createCell(admin.staff_id));
        row.appendChild(createCell(admin.email));
        row.appendChild(createCell(admin.admin_role));

        row.appendChild(
            createCell(admin.account_status, "admin-status")
        );

        const actionCell = document.createElement("td");

        if (String(admin.user_id) === String(currentAdminId)) {

            actionCell.textContent = "Your account — protected";

        } else if (
            admin.account_status === "active" ||
            admin.account_status === "suspended"
        ) {

            const select = document.createElement("select");
            select.className = "admin-status-select";

            [
                ["active", "Active"],
                ["suspended", "Suspended"]
            ].forEach(function (status) {

                const option = document.createElement("option");
                option.value = status[0];
                option.textContent = status[1];
                option.selected = admin.account_status === status[0];

                select.appendChild(option);
            });

            const button = document.createElement("button");
            button.type = "button";
            button.className = "update-admin-status";
            button.dataset.userId = admin.user_id;
            button.textContent = "Update";

            actionCell.appendChild(select);
            actionCell.appendChild(document.createTextNode(" "));
            actionCell.appendChild(button);

        } else {

            actionCell.textContent = "Pending account";
        }

        row.appendChild(actionCell);

        return row;
    }

    function renderAdmins(admins) {

        tableBody.replaceChildren();

        if (!admins || admins.length === 0) {

            const row = document.createElement("tr");
            const cell = document.createElement("td");

            cell.colSpan = 7;
            cell.textContent = "No administrators found.";

            row.appendChild(cell);
            tableBody.appendChild(row);

            return;
        }

        admins.forEach(function (admin) {
            tableBody.appendChild(createAdminRow(admin));
        });
    }

    async function searchAdmins() {

        const keyword = searchInput.value.trim();

        try {

            const params = new URLSearchParams({
                action: "search",
                keyword: keyword
            });

            const response = await fetch(
                "admin-list-api.php?" + params.toString(),
                {
                    method: "GET",
                    headers: {
                        "Accept": "application/json"
                    }
                }
            );

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || "Unable to search administrators.");
            }

            renderAdmins(result.data.admins);

            showMessage(
                keyword === ""
                    ? "All administrators loaded."
                    : "Search completed successfully.",
                true
            );

        } catch (error) {

            showMessage(error.message, false);
        }
    }

    searchForm.addEventListener("submit", function (event) {
        event.preventDefault();

        clearTimeout(searchTimer);
        searchAdmins();
    });

    searchInput.addEventListener("input", function () {

        clearTimeout(searchTimer);

        searchTimer = setTimeout(searchAdmins, 350);
    });

    clearButton.addEventListener("click", function () {

        searchInput.value = "";

        clearTimeout(searchTimer);
        searchAdmins();
    });

    tableBody.addEventListener("click", async function (event) {

        const button = event.target.closest(".update-admin-status");

        if (!button) {
            return;
        }

        const userId = button.dataset.userId;
        const row = button.closest("tr");
        const statusSelect = row.querySelector(".admin-status-select");
        const statusCell = row.querySelector(".admin-status");

        const selectedStatus = statusSelect.value;

        if (!confirm("Are you sure you want to change this administrator's status?")) {
            return;
        }

        const formData = new URLSearchParams();

        formData.append("action", "update_status");
        formData.append("csrf_token", csrfToken);
        formData.append("user_id", userId);
        formData.append("status", selectedStatus);

        button.disabled = true;
        button.textContent = "Updating...";

        try {

            const response = await fetch("admin-list-api.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded",
                    "Accept": "application/json"
                },
                body: formData.toString()
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || "Status update failed.");
            }

            statusCell.textContent = selectedStatus;

            showMessage(result.message, true);

        } catch (error) {

            showMessage(error.message, false);

        } finally {

            button.disabled = false;
            button.textContent = "Update";
        }
    });

});
