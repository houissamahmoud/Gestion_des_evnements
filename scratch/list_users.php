<?php
require_once 'config/Database.php';
$db = Database::getInstance()->getConnection();
$stmt = $db->query("SELECT email, role FROM organisateurs LIMIT 5");
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
?>
