<?php
function q($conn, $sql, $types, ...$args) {
    $s = $conn->prepare($sql);
    $s->bind_param($types, ...$args);
    $s->execute();
    return $s;
}
function searchInternships($conn, $cid, $term) {
    $like = "%$term%";
    return q($conn, "SELECT * FROM internships WHERE company_id=? AND (title LIKE ? OR location LIKE ?) ORDER BY id DESC", "iss", $cid, $like, $like)->get_result()->fetch_all(MYSQLI_ASSOC);
}
function findInternship($conn, $cid, $id) {
    return q($conn, "SELECT * FROM internships WHERE id=? AND company_id=?", "ii", $id, $cid)->get_result()->fetch_assoc();
}
function saveInternship($conn, $cid, $id, $d) {
    $v = [$d["title"], $d["location"], (int)$d["stipend"], $d["deadline"], $d["description"]];
    if ($id) q($conn, "UPDATE internships SET title=?, location=?, stipend=?, deadline=?, description=? WHERE id=? AND company_id=?", "ssissii", ...[...$v, $id, $cid]);
    else q($conn, "INSERT INTO internships (title,location,stipend,deadline,description,company_id) VALUES (?,?,?,?,?,?)", "ssissi", ...[...$v, $cid]);
}
function deleteInternship($conn, $cid, $id) {
    return q($conn, "DELETE FROM internships WHERE id=? AND company_id=?", "ii", $id, $cid)->affected_rows > 0;
}
function getApplicants($conn, $cid) {
    return q($conn, "SELECT a.*, i.title FROM applications a JOIN internships i ON i.id=a.internship_id WHERE i.company_id=? ORDER BY a.id DESC", "i", $cid)->get_result()->fetch_all(MYSQLI_ASSOC);
}
function setStatus($conn, $cid, $id, $status) {
    q($conn, "UPDATE applications a JOIN internships i ON i.id=a.internship_id SET a.status=? WHERE a.id=? AND i.company_id=?", "sii", $status, $id, $cid);
}
