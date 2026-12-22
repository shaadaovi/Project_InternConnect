
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('announcement-form');
    const feedback = document.getElementById('announcement-feedback');
    const tableBody = document.getElementById('announcement-table-body');

    const publishButton = document.getElementById('publish-announcement');
    const cancelButton = document.getElementById('cancel-edit');

    const announcementIdInput = document.getElementById('announcement-id');
    const titleInput = document.getElementById('announcement-title');
    const messageInput = document.getElementById('announcement-message');
    const audienceInput = document.getElementById('announcement-audience');

    const formHeading = document.getElementById('announcement-form-heading');

    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    // Send AJAX request to the announcement API.
    async function sendRequest(formData) {

        formData.append('csrf_token', csrfToken);

        const response = await fetch('admin-announcements-api.php', {
            method: 'POST',
            body: formData
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Announcement request failed.');
        }

        renderAnnouncements(result.data.announcements);

        return result;
    }

    // Create a table cell safely.
    function createCell(value) {

        const cell = document.createElement('td');

        cell.textContent = value ?? '';

        return cell;
    }

    // Display announcements.
    function renderAnnouncements(announcements) {

        tableBody.innerHTML = '';

        if (!announcements || announcements.length === 0) {

            const row = document.createElement('tr');
            const cell = createCell('No announcements found.');

            cell.colSpan = 9;

            row.appendChild(cell);
            tableBody.appendChild(row);

            return;
        }

        announcements.forEach(function (announcement) {

            const row = document.createElement('tr');

            row.dataset.id = announcement.announcement_id;

            const fields = [
                announcement.announcement_id,
                announcement.title,
                announcement.message,
                announcement.audience,
                announcement.status,
                announcement.admin_name,
                announcement.created_at,
                announcement.published_at || ''
            ];

            fields.forEach(function (value) {
                row.appendChild(createCell(value));
            });

            const actionsCell = document.createElement('td');

            if (announcement.status !== 'archived') {

                const editButton = document.createElement('button');

                editButton.type = 'button';
                editButton.className = 'edit-announcement';
                editButton.textContent = 'Edit';

                const archiveButton = document.createElement('button');

                archiveButton.type = 'button';
                archiveButton.className = 'archive-announcement';
                archiveButton.textContent = 'Archive';

                actionsCell.appendChild(editButton);
                actionsCell.appendChild(document.createTextNode(' '));
                actionsCell.appendChild(archiveButton);

            } else {

                actionsCell.textContent = 'Archived';

            }

            row.appendChild(actionsCell);

            tableBody.appendChild(row);

        });

    }

    // Reset the form to create mode.
    function resetAnnouncementForm() {

        form.reset();

        announcementIdInput.value = '';

        formHeading.textContent = 'Create New Announcement';

        publishButton.textContent = 'Publish Announcement';

        cancelButton.hidden = true;
    }

    // Create or update announcement.
    form.addEventListener('submit', async function (event) {

        event.preventDefault();

        feedback.textContent = '';

        const isEditing = announcementIdInput.value !== '';

        publishButton.disabled = true;
        publishButton.textContent = isEditing ? 'Updating...' : 'Publishing...';

        const formData = new FormData(form);

        formData.append('action', isEditing ? 'update' : 'create');

        try {

            const result = await sendRequest(formData);

            feedback.textContent = result.message;
            feedback.style.color = 'green';

            resetAnnouncementForm();

        } catch (error) {

            feedback.textContent = error.message;
            feedback.style.color = 'red';

        } finally {

            publishButton.disabled = false;

            if (announcementIdInput.value !== '') {
                publishButton.textContent = 'Save Changes';
            } else {
                publishButton.textContent = 'Publish Announcement';
            }

        }

    });

    // Handle Edit and Archive buttons.
    tableBody.addEventListener('click', async function (event) {

        const editButton = event.target.closest('.edit-announcement');
        const archiveButton = event.target.closest('.archive-announcement');

        const row = event.target.closest('tr');

        if (!row) {
            return;
        }

        const announcementId = row.dataset.id;

        // Edit announcement.
        if (editButton) {

            if (row.cells[4].textContent === 'archived') {
                return;
            }

            announcementIdInput.value = announcementId;

            titleInput.value = row.cells[1].textContent;
            messageInput.value = row.cells[2].textContent;
            audienceInput.value = row.cells[3].textContent;

            formHeading.textContent = 'Edit Announcement';

            publishButton.textContent = 'Save Changes';

            cancelButton.hidden = false;

            feedback.textContent = 'Editing announcement #' + announcementId;
            feedback.style.color = 'blue';

            form.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });

            return;
        }

        // Archive announcement.
        if (archiveButton) {

            const confirmed = window.confirm(
                'Are you sure you want to archive this announcement?'
            );

            if (!confirmed) {
                return;
            }

            archiveButton.disabled = true;
            feedback.textContent = 'Archiving announcement...';

            const formData = new FormData();

            formData.append('action', 'archive');
            formData.append('announcement_id', announcementId);

            try {

                const result = await sendRequest(formData);

                feedback.textContent = result.message;
                feedback.style.color = 'green';

                if (announcementIdInput.value === announcementId) {
                    resetAnnouncementForm();
                }

            } catch (error) {

                feedback.textContent = error.message;
                feedback.style.color = 'red';

                archiveButton.disabled = false;

            }

        }

    });

    // Cancel editing.
    cancelButton.addEventListener('click', function () {

        resetAnnouncementForm();

        feedback.textContent = 'Editing cancelled.';
        feedback.style.color = 'blue';

    });

});
