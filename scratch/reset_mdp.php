<?php
require_once 'config/Database.php';
$db = Database::getInstance()->getConnection();
$new_mdp = "admin123456";
$hash = password_hash($new_mdp, PASSWORD_DEFAULT);

$stmt = $db->prepare("UPDATE organisateurs SET motdepasse = ?, confirm_mdp = ? WHERE email = ?");
if ($stmt->execute([$hash, $hash, 'daoudyoussef2020@gmail.com'])) {
    echo "Le mot de passe pour daoudyoussef2020@gmail.com a été réinitialisé à : " . $new_mdp;
} else {
    echo "Erreur lors de la réinitialisation.";
}
?>
