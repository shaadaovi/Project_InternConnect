document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('invitation-form');
    const feedback = document.getElementById('invitation-feedback');
    const tableBody = document.getElementById('invitation-table-body');
    const generateButton = document.getElementById('generate-invitation-button');

    const invitationSection = document.getElementById('new-invitation-section');
    const invitationCodeElement = document.getElementById('generated-invitation-code');
    const copyButton = document.getElementById('copy-invitation-code');

    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    let currentInvitationCode = '';

    // Render invitation records.
    function renderInvitations(invitations) {

        tableBody.innerHTML = '';

        if (!invitations || invitations.length === 0) {

            const row = document.createElement('tr');
            const cell = document.createElement('td');

            cell.colSpan = 7;
            cell.textContent = 'No invitations found.';

            row.appendChild(cell);
            tableBody.appendChild(row);

            return;
        }

        invitations.forEach(function (invitation) {

            const row = document.createElement('tr');

            let status;

            if (invitation.used_at !== null) {
                status = 'Used';
            } else if (
                new Date(invitation.expires_at.replace(' ', 'T')).getTime() <
                Date.now()
            ) {
                status = 'Expired';
            } else {
                status = 'Active';
            }

            const fields = [
                invitation.invitation_id,
                invitation.admin_role,
                invitation.created_by_name,
                invitation.created_at,
                invitation.expires_at,
                invitation.used_at || 'Not used',
                status
            ];

            fields.forEach(function (value) {

                const cell = document.createElement('td');
                cell.textContent = value ?? '';

                row.appendChild(cell);

            });

            tableBody.appendChild(row);

        });

    }

    // Generate invitation using AJAX.
    form.addEventListener('submit', async function (event) {

        event.preventDefault();

        feedback.textContent = '';
        invitationSection.hidden = true;
        currentInvitationCode = '';

        generateButton.disabled = true;
        generateButton.textContent = 'Generating...';

        const formData = new FormData(form);

        formData.append('csrf_token', csrfToken);

        try {

            const response = await fetch('admin-invitations-api.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || 'Unable to generate invitation.');
            }

            // Update invitation table.
            renderInvitations(result.data.invitations);

            // Display the newly generated code once.
            currentInvitationCode = result.data.invitation_code;

            invitationCodeElement.textContent = currentInvitationCode;
            invitationSection.hidden = false;

            feedback.textContent = result.message;
            feedback.style.color = 'green';

            form.reset();

        } catch (error) {

            feedback.textContent = error.message;
            feedback.style.color = 'red';

        } finally {

            generateButton.disabled = false;
            generateButton.textContent = 'Generate Invitation';

        }

    });

    // Copy invitation code.
    copyButton.addEventListener('click', async function () {

        if (!currentInvitationCode) {
            feedback.textContent = 'No invitation code available.';
            feedback.style.color = 'red';
            return;
        }

        try {

            await navigator.clipboard.writeText(currentInvitationCode);

            feedback.textContent = 'Invitation code copied successfully.';
            feedback.style.color = 'green';

        } catch (error) {

            feedback.textContent = 'Unable to copy automatically. Please select and copy the code manually.';
            feedback.style.color = 'red';

        }

    });

});