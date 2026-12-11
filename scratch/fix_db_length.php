<?php
require_once 'config/Database.php';
$db = Database::getInstance()->getConnection();
try {
    $db->exec("ALTER TABLE participants MODIFY motdepasse VARCHAR(255)");
    $db->exec("ALTER TABLE participants MODIFY confirm_mdp VARCHAR(255)");
    echo "Database fixed!\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
