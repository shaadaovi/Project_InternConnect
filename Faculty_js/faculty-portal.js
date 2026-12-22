// Live student search (AJAX + JSON)
const search = document.getElementById("search");

if (search) {
    const results = document.getElementById("results");
    const status = document.getElementById("search-status");
    let timer;
    let latest = 0;

    async function loadStudents() {
        const request = ++latest;

        try {
            const response = await fetch("faculty-search-students.php?q=" +
                encodeURIComponent(search.value.trim()));
            const data = await response.json();

            if (request !== latest) return; // an older, slower reply
            if (!response.ok) throw new Error(data.error);

            results.innerHTML = "";
            status.textContent = data.students.length ? "" : "No students found.";

            data.students.forEach(function (s) {
                const link = document.createElement("a");
                link.href = "faculty-students.php?id=" + s.student_id;
                link.textContent = s.first_name + " " + s.last_name + " (" +
                    s.university_student_id + ")";

                const item = document.createElement("li");
                item.appendChild(link);
                results.appendChild(item);
            });
        } catch (error) {
            status.textContent = "Could not load students. Refresh the page and try again.";
        }
    }

    search.addEventListener("input", function () {
        clearTimeout(timer);
        timer = setTimeout(loadStudents, 300);
    });

    loadStudents();
}

// Note validation and delete confirmation
document.querySelectorAll(".note-form").forEach(function (form) {
    form.addEventListener("submit", function (event) {
        if (event.submitter && event.submitter.value === "delete") {
            if (!confirm("Delete this note?")) event.preventDefault();
            return;
        }

        const box = form.querySelector("textarea");
        const length = box.value.trim().length;
        box.setCustomValidity(length < 5 || length > 500 ?
            "Note must be 5 to 500 characters." : "");

        if (!box.reportValidity()) event.preventDefault();
    });

    form.querySelector("textarea").addEventListener("input", function () {
        this.setCustomValidity("");
    });
});
