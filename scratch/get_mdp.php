<?php
require_once 'config/Database.php';
$db = Database::getInstance()->getConnection();
$stmt = $db->prepare("SELECT email, motdepasse, confirm_mdp FROM organisateurs WHERE email = ?");
$stmt->execute(['daoudyoussef2020@gmail.com']);
print_r($stmt->fetch(PDO::FETCH_ASSOC));
?>
