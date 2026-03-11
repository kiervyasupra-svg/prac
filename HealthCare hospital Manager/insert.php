<?php



function insertPatient(PDO $pdo, string $full_name, int $age, string $gender, string $contact): int {
    $stmt = $pdo->prepare("INSERT INTO patients (full_name, age, gender, contact_number) VALUES (?,?,?,?)");
    $stmt->execute([$full_name, $age, $gender, $contact]);
    return (int)$pdo->lastInsertId();
}

function insertConsultation(PDO $pdo, int $patient_id, string $doctor_name, string $consultation_date, string $diagnosis, string $treatment): int {
    $stmt = $pdo->prepare("INSERT INTO consultations (patient_id, doctor_name, consultation_date, diagnosis, treatment) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$patient_id, $doctor_name, $consultation_date, $diagnosis, $treatment]);
    return (int)$pdo->lastInsertId();
}

?>

