<?php
require_once 'app/Models/Organisateur.php';
$model = new Organisateur();
$email = "daoudyoussef2020@gmail.com";
$mdp = "admin123456";

$user = $model->findByEmail($email);
if ($user) {
    echo "User found. Role: " . $user['role'] . "\n";
    if (password_verify($mdp, $user['motdepasse'])) {
        echo "Password verified!\n";
    } else {
        echo "Password failed!\n";
    }
} else {
    echo "User not found.\n";
}
?>
