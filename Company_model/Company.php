<?php
function findCompanyByEmail($conn, $email) {
    $stmt = $conn->prepare("SELECT * FROM companies WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function createCompany($conn, $d) {
    $hash = password_hash($d['password'], PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO companies (company_name, industry, website, company_size, address, description, recruiter_name, designation, email, phone, password) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param("sssssssssss", $d['company_name'], $d['industry'], $d['website'], $d['company_size'], $d['address'], $d['description'], $d['recruiter_name'], $d['designation'], $d['email'], $d['phone'], $hash);
    return $stmt->execute();
}

function findCompanyById($conn, $id) {
    $s = $conn->prepare("SELECT * FROM companies WHERE id=?");
    $s->bind_param("i", $id);
    $s->execute();
    return $s->get_result()->fetch_assoc();
}
function updateCompany($conn, $id, $d) {
    $s = $conn->prepare("UPDATE companies SET company_name=?, website=?, address=?, description=?, recruiter_name=?, designation=?, phone=? WHERE id=?");
    $s->bind_param("sssssssi", $d["company_name"], $d["website"], $d["address"], $d["description"], $d["recruiter_name"], $d["designation"], $d["phone"], $id);
    $s->execute();
}
