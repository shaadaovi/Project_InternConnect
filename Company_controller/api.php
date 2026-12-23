<?php
session_start();
header("Content-Type: application/json");
require "../config/db.php";
require "../Company_model/Internship.php";

$cid = $_SESSION["company_id"] ?? 0;
if (!$cid) { http_response_code(401); echo json_encode(["ok" => false]); exit; }

$action = $_REQUEST["action"] ?? "";
$post = $_SERVER["REQUEST_METHOD"] === "POST";
$id = (int)($_POST["id"] ?? 0);

if ($action === "search") {
    echo json_encode(["ok" => true, "items" => searchInternships($conn, $cid, trim($_GET["term"] ?? ""))]);
} elseif ($post && $action === "delete") {
    echo json_encode(["ok" => deleteInternship($conn, $cid, $id)]);
} elseif ($post && $action === "status" && in_array($_POST["status"] ?? "", ["Accepted", "Rejected"], true)) {
    setStatus($conn, $cid, $id, $_POST["status"]);
    echo json_encode(["ok" => true, "status" => $_POST["status"]]);
} else {
    http_response_code(400);
    echo json_encode(["ok" => false]);
}
