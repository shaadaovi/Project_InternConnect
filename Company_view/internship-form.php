<?php
include "header.php";
require "../config/db.php";
require "../Company_model/Internship.php";
$id = (int)($_GET["id"] ?? 0);
$row = $id ? findInternship($conn, $_SESSION["company_id"], $id) : [];
if ($row === null) { echo "<p>Internship not found.</p></main></body></html>"; exit; }
$v = ($_SESSION["old"] ?? []) + $row;
unset($_SESSION["old"]);
?>
<h1><?= $id ? "Edit" : "Post" ?> internship</h1>
<form class="card" action="../Company_controller/CompanyController.php" method="post">
<input type="hidden" name="action" value="save_internship">
<input type="hidden" name="id" value="<?= $id ?>">
<label>Title <input name="title" value="<?= e($v["title"] ?? "") ?>"></label>
<label>Location <input name="location" value="<?= e($v["location"] ?? "") ?>"></label>
<label>Monthly stipend (BDT) <input name="stipend" value="<?= e($v["stipend"] ?? "0") ?>"></label>
<label>Deadline <input type="date" name="deadline" value="<?= e($v["deadline"] ?? "") ?>"></label>
<label>Description <textarea name="description" rows="4"><?= e($v["description"] ?? "") ?></textarea></label>
<button>Save</button>
</form>
</main></body></html>
