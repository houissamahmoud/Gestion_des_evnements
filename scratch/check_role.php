<?php
require_once 'config/Database.php';
$db = Database::getInstance()->getConnection();
$stmt = $db->query("SELECT email, role FROM organisateurs WHERE email = 'daoudyoussef2020@gmail.com'");
print_r($stmt->fetch(PDO::FETCH_ASSOC));
?>
