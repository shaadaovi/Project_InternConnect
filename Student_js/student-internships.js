// Live internship search with AJAX + JSON (no page reload)

const searchForm = document.getElementById("searchForm");
const searchBox  = document.getElementById("searchBox");
const typeSelect = document.getElementById("typeSelect");
const listBox    = document.getElementById("internshipList");
const csrfToken  = listBox.dataset.csrf;

let timer = null;

// Small helper: create an element and set its text safely
function makeElement(tag, text, className) {
    const el = document.createElement(tag);
    if (text !== undefined) { el.textContent = text; }
    if (className) { el.className = className; }
    return el;
}

function makeApplyForm(internshipId) {
    const form = document.createElement("form");
    form.method = "post";

    const token = document.createElement("input");
    token.type = "hidden"; token.name = "csrf_token"; token.value = csrfToken;

    const id = document.createElement("input");
    id.type = "hidden"; id.name = "internship_id"; id.value = internshipId;

    const label = makeElement("label", "Cover letter (optional)");
    const area = document.createElement("textarea");
    area.name = "cover-letter"; area.rows = 2; area.maxLength = 2000;
    label.appendChild(area);

    const button = makeElement("button", "Apply", "btn");
    button.type = "submit";

    form.append(token, id, label, button);
    return form;
}

function renderInternships(items) {
    listBox.innerHTML = "";

    if (items.length === 0) {
        listBox.appendChild(makeElement("p", "No internships found.", "muted"));
        return;
    }

    items.forEach(function (item) {
        const card = makeElement("section", undefined, "panel");

        card.appendChild(makeElement("h2", item.title));
        card.appendChild(makeElement("p",
            [item.company_name, item.location, item.internship_type, item.duration]
                .filter(Boolean).join(" · "), "muted"));
        card.appendChild(makeElement("p", item.description));

        if (item.requirements) {
            card.appendChild(makeElement("p", "Requirements: " + item.requirements));
        }

        card.appendChild(makeElement("p",
            "Stipend: " + (item.stipend || "Not specified") +
            " · Deadline: " + (item.application_deadline || "Open")));

        if (Number(item.already_applied) > 0) {
            card.appendChild(makeElement("span", "Already applied", "badge"));
        } else {
            card.appendChild(makeApplyForm(item.internship_id));
        }

        listBox.appendChild(card);
    });
}

function loadInternships() {
    const params = new URLSearchParams({
        q: searchBox.value.trim(),
        type: typeSelect.value
    });

    fetch("student-search-internships.php?" + params.toString())
        .then(function (response) { return response.json(); })
        .then(function (data) {
            if (data.success) { renderInternships(data.items); }
        })
        .catch(function () {
            listBox.innerHTML = "";
            listBox.appendChild(makeElement("p", "Could not load internships. Please try again.", "muted"));
        });
}

// Search while typing (wait 300 ms after the last key)
searchBox.addEventListener("input", function () {
    clearTimeout(timer);
    timer = setTimeout(loadInternships, 300);
});

typeSelect.addEventListener("change", loadInternships);

// The Search button also uses AJAX
searchForm.addEventListener("submit", function (event) {
    event.preventDefault();
    loadInternships();
});