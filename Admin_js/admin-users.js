document.addEventListener("DOMContentLoaded", function () {

    const searchForm = document.getElementById("user-search-form");
    const searchInput = document.getElementById("user-search");
    const clearButton = document.getElementById("clear-search");
    const tableBody = document.getElementById("users-table-body");
    const messageBox = document.getElementById("ajax-message");

    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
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

    function createUserRow(user) {

        const row = document.createElement("tr");
        row.dataset.userId = user.user_id;

        row.appendChild(createCell(user.user_id));
        row.appendChild(createCell(user.display_name));
        row.appendChild(createCell(user.email));
        row.appendChild(createCell(user.role));

        row.appendChild(
            createCell(user.account_status, "user-status")
        );

        row.appendChild(createCell(user.created_at));

        const actionCell = document.createElement("td");

        const statusSelect = document.createElement("select");
        statusSelect.className = "status-select";
        statusSelect.setAttribute(
            "aria-label",
            "Account status for user " + user.user_id
        );

        const statuses = [
            ["active", "Active"],
            ["suspended", "Suspended"],
            ["pending", "Pending"]
        ];

        statuses.forEach(function (status) {

            const option = document.createElement("option");

            option.value = status[0];
            option.textContent = status[1];
            option.selected = user.account_status === status[0];

            statusSelect.appendChild(option);
        });

        const updateButton = document.createElement("button");

        updateButton.type = "button";
        updateButton.className = "update-status-button";
        updateButton.dataset.userId = user.user_id;
        updateButton.textContent = "Update";
        
        if (String(user.user_id) === String(currentAdminId)) {

    statusSelect.disabled = true;
    updateButton.disabled = true;

    const note = document.createElement("small");
    note.textContent = "Your account";

    actionCell.appendChild(note);
}

        actionCell.appendChild(statusSelect);
        actionCell.appendChild(document.createTextNode(" "));
        actionCell.appendChild(updateButton);

        row.appendChild(actionCell);

        return row;
    }

    function renderUsers(users) {

        tableBody.replaceChildren();

        if (!users || users.length === 0) {

            const row = document.createElement("tr");
            const cell = document.createElement("td");

            cell.colSpan = 7;
            cell.textContent = "No users found.";

            row.appendChild(cell);
            tableBody.appendChild(row);

            return;
        }

        users.forEach(function (user) {
            tableBody.appendChild(createUserRow(user));
        });
    }

    // Retrieve users through AJAX.
    async function searchUsers() {

        const keyword = searchInput.value.trim();

        try {

            const params = new URLSearchParams({
                action: "search",
                keyword: keyword
            });

            const response = await fetch(
                "admin-users-api.php?" + params.toString(),
                {
                    method: "GET",
                    headers: {
                        "Accept": "application/json"
                    }
                }
            );

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || "Unable to retrieve users.");
            }

            renderUsers(result.data.users);

            showMessage(
                keyword === ""
                    ? "All users loaded."
                    : "Search completed successfully.",
                true
            );

        } catch (error) {

            showMessage(error.message, false);
        }
    }

    // Search when the form is submitted.
    searchForm.addEventListener("submit", function (event) {

        event.preventDefault();

        clearTimeout(searchTimer);
        searchUsers();
    });

    // Live search while typing.
    searchInput.addEventListener("input", function () {

        clearTimeout(searchTimer);

        searchTimer = setTimeout(function () {
            searchUsers();
        }, 350);
    });

    // Clear search.
    clearButton.addEventListener("click", function () {

        searchInput.value = "";

        clearTimeout(searchTimer);
        searchUsers();
    });

    // Update account status through AJAX.
    tableBody.addEventListener("click", async function (event) {

        const button = event.target.closest(".update-status-button");

        if (!button) {
            return;
        }

        const userId = button.dataset.userId;
        const row = button.closest("tr");
        const statusSelect = row.querySelector(".status-select");
        const statusCell = row.querySelector(".user-status");

        const selectedStatus = statusSelect.value;

        const formData = new URLSearchParams();

        formData.append("action", "update_status");
        formData.append("csrf_token", csrfToken);
        formData.append("user_id", userId);
        formData.append("status", selectedStatus);

        button.disabled = true;
        button.textContent = "Updating...";

        try {

            const response = await fetch("admin-users-api.php", {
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

            statusCell.textContent = result.data.account_status;

            showMessage(result.message, true);

        } catch (error) {

            showMessage(error.message, false);

        } finally {

            button.disabled = false;
            button.textContent = "Update";
        }
    });

});