<?php
require_once __DIR__ . '/app/company-bootstrap.php';

$stats = $controller->stats($profile['company_id']);
$recent = array_slice($controller->internships($profile['company_id']), 0, 5);

require_once __DIR__ . '/app/Views/Company/dashboard.php';
