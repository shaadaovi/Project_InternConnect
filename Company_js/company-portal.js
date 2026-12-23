const api = "../Company_controller/api.php";
const post = data => fetch(api, { method: "POST", body: new URLSearchParams(data) }).then(r => r.json());
const failed = () => alert("Request failed. Please try again.");
const list = document.getElementById("list");

function button(text, onClick) {
    const b = document.createElement("button");
    b.textContent = text;
    b.onclick = onClick;
    return b;
}

function load(term = "") {
    fetch(api + "?action=search&term=" + encodeURIComponent(term))
        .then(r => r.json())
        .then(data => {
            list.innerHTML = "";
            data.items.forEach(item => {
                const row = list.insertRow();
                [item.title, item.location, item.stipend, item.deadline].forEach(v => row.insertCell().textContent = v);
                row.insertCell().append(
                    button("Edit", () => location.href = "internship-form.php?id=" + item.id),
                    button("Delete", () => {
                        if (confirm("Delete this internship?"))
                            post({ action: "delete", id: item.id }).then(res => res.ok ? row.remove() : failed()).catch(failed);
                    })
                );
            });
        })
        .catch(failed);
}

if (list) {
    load();
    document.getElementById("search").addEventListener("input", e => load(e.target.value));
}

document.querySelectorAll("[data-status]").forEach(b => b.addEventListener("click", () => {
    const row = b.closest("tr");
    post({ action: "status", id: row.dataset.id, status: b.dataset.status })
        .then(res => res.ok ? row.querySelector(".status").textContent = res.status : failed())
        .catch(failed);
}));
