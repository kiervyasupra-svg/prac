<?php



function updatePatient(PDO $pdo, int $patient_id, string $full_name, int $age, string $gender, string $contact): void {
    $stmt = $pdo->prepare("UPDATE patients SET full_name = ?, age = ?, gender = ?, contact_number = ? WHERE patient_id = ?");
    $stmt->execute([$full_name, $age, $gender, $contact, $patient_id]);
}

function updateConsultation(PDO $pdo, int $patient_id, string $doctor_name, string $consultation_date, string $diagnosis, string $treatment): void {
    $stmt = $pdo->prepare("UPDATE consultations SET doctor_name = ?, consultation_date = ?, diagnosis = ?, treatment = ? WHERE patient_id = ?");
    $stmt->execute([$doctor_name, $consultation_date, $diagnosis, $treatment, $patient_id]);
}

?>

