<?php
include "header.php";
require "../config/db.php";
require "../Company_model/Company.php";
$c = findCompanyById($conn, $_SESSION["company_id"]);
?>
<h1>Company profile</h1>
<p><?= e($c["industry"]) ?> · <?= e($c["company_size"]) ?> employees · <?= e($c["email"]) ?></p>
<form class="card" action="../Company_controller/CompanyController.php" method="post">
<input type="hidden" name="action" value="profile">
<?php foreach (["company_name"=>"Company name","website"=>"Website","address"=>"Address","description"=>"About","recruiter_name"=>"Contact name","designation"=>"Designation","phone"=>"Phone"] as $k => $label): ?>
<label><?= $label ?> <input name="<?= $k ?>" value="<?= e($c[$k]) ?>"></label>
<?php endforeach; ?>
<button>Update profile</button>
</form>
</main></body></html>
