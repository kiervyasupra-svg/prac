<?php


function deleteUser(PDO $pdo, int $users_id): void {
    $stmt = $pdo->prepare("DELETE FROM consultations WHERE patient_id = ?");
    $stmt->execute([$users_id]);
    $stmt2 = $pdo->prepare("DELETE FROM patients WHERE patient_id = ?");
    $stmt2->execute([$users_id]);
}

?>

