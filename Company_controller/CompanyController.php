<?php
session_start();
require "../config/db.php";
require "../Company_model/Company.php";
require "../Company_model/Internship.php";

function input($key) {
    return isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : "";
}

function go($page) {
    header("Location: ../Company_view/$page");
    exit;
}

$action = input("action");

if ($action === "register") {
    $fields = ["company_name","industry","website","company_size","address","description","recruiter_name","designation","email","phone"];
    $d = [];
    foreach ($fields as $f) $d[$f] = input($f);
    $d["password"] = $_POST["password"] ?? "";
    $confirm = $_POST["confirm_password"] ?? "";

    $errors = [];
    foreach (["company_name","designation"] as $f) {
        if (empty($d[$f])) $errors[] = ucfirst(str_replace("_", " ", $f)) . " cannot be empty.";
    }
    if (!in_array($d["industry"], ["Information Technology","Software Development","Finance","Education","Healthcare","Marketing","Manufacturing","Other"], true))
        $errors[] = "Select a valid industry.";
    if (!in_array($d["company_size"], ["1-10","11-50","51-200","201-500","500+"], true))
        $errors[] = "Select a valid company size.";

    // Five rules from Lab Task 03
    if ($d["website"] !== "" && !str_starts_with(strtolower($d["website"]), "https://www."))
        $errors[] = "Website must start with https://www.";
    if (!preg_match('/\b\d{4}\b/', $d["address"]))
        $errors[] = "Address must include a 4-digit postal code.";
    if (!preg_match('/^[A-Za-z ]+$/', $d["recruiter_name"]))
        $errors[] = "Contact name should contain only letters.";
    if (!ctype_digit($d["phone"]))
        $errors[] = "Contact number should contain only digits.";
    if (strcmp($d["password"], $confirm) !== 0)
        $errors[] = "Passwords do not match.";

    if (!filter_var($d["email"], FILTER_VALIDATE_EMAIL))
        $errors[] = "Enter a valid email address.";
    elseif (findCompanyByEmail($conn, $d["email"]))
        $errors[] = "This email is already registered.";
    if (strlen($d["password"]) < 8)
        $errors[] = "Password must be at least 8 characters.";

    if ($errors) {
        unset($d["password"]);
        $_SESSION["errors"] = $errors;
        $_SESSION["old"] = $d;
        go("company-register.php");
    }
    createCompany($conn, $d);
    $_SESSION["success"] = "Account created. Please log in.";
    go("company-login.php");
}

if ($action === "login") {
    $email = input("email");
    $password = $_POST["password"] ?? "";
    $errors = [];
    if (input("account_type") !== "company") $errors[] = "Select the Company account type.";
    if (empty($email)) $errors[] = "Email cannot be empty.";
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Enter a valid email address.";
    if (empty($password)) $errors[] = "Password cannot be empty.";
    elseif (strlen($password) < 8) $errors[] = "Password must be at least 8 characters.";

    if (!$errors) {
        $company = findCompanyByEmail($conn, $email);
        if ($company && password_verify($password, $company["password"])) {
            session_regenerate_id(true);
            $_SESSION["company_id"] = $company["id"];
            $_SESSION["company_name"] = $company["company_name"];
            if (isset($_POST["remember"])) setcookie("company_email", $email, time() + 86400 * 30, "/");
            else setcookie("company_email", "", time() - 3600, "/");
            go("company-dashboard.php");
        }
        $errors[] = "Wrong email or password.";
    }
    $_SESSION["errors"] = $errors;
    go("company-login.php");
}

$cid = $_SESSION["company_id"] ?? 0;
if (in_array($action, ["profile", "save_internship"], true) && !$cid) go("company-login.php");

if ($action === "profile") {
    $d = [];
    foreach (["company_name","website","address","description","recruiter_name","designation","phone"] as $f) $d[$f] = input($f);
    $errors = [];
    if (empty($d["company_name"]) || empty($d["designation"])) $errors[] = "Company name and designation are required.";
    if ($d["website"] !== "" && !str_starts_with(strtolower($d["website"]), "https://www.")) $errors[] = "Website must start with https://www.";
    if (!preg_match('/\b\d{4}\b/', $d["address"])) $errors[] = "Address must include a 4-digit postal code.";
    if (!preg_match('/^[A-Za-z ]+$/', $d["recruiter_name"])) $errors[] = "Contact name should contain only letters.";
    if (!ctype_digit($d["phone"])) $errors[] = "Contact number should contain only digits.";
    if ($errors) $_SESSION["errors"] = $errors;
    else {
        updateCompany($conn, $cid, $d);
        $_SESSION["company_name"] = $d["company_name"];
        $_SESSION["success"] = "Profile updated.";
    }
    go("company-profile.php");
}

if ($action === "save_internship") {
    $id = (int)input("id");
    $d = [];
    foreach (["title","location","stipend","deadline","description"] as $f) $d[$f] = input($f);
    $errors = [];
    if (strlen($d["title"]) < 3) $errors[] = "Title must be at least 3 characters.";
    if (empty($d["location"])) $errors[] = "Location cannot be empty.";
    if (!ctype_digit($d["stipend"])) $errors[] = "Stipend must be a whole number (0 if unpaid).";
    $date = explode("-", $d["deadline"]);
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $d["deadline"]) || !checkdate((int)$date[1], (int)$date[2], (int)$date[0]) || $d["deadline"] < date("Y-m-d"))
        $errors[] = "Choose a valid deadline, today or later.";
    if (empty($d["description"])) $errors[] = "Description cannot be empty.";
    if ($errors) {
        $_SESSION["errors"] = $errors;
        $_SESSION["old"] = $d;
        go("internship-form.php" . ($id ? "?id=$id" : ""));
    }
    saveInternship($conn, $cid, $id, $d);
    $_SESSION["success"] = "Internship saved.";
    go("company-dashboard.php");
}

if ($action === "logout") {
    $_SESSION = [];
    session_destroy();
    go("company-login.php");
}

go("company-login.php");
