<?php
function getUsers(PDO $pdo, string $search = ''): array {
    if ($search !== '') {
        $stmt = $pdo->prepare(
            "SELECT p.*, c.doctor_name, c.consultation_date, c.diagnosis, c.treatment
             FROM patients p
             LEFT JOIN consultations c ON p.patient_id = c.patient_id
             WHERE p.full_name LIKE ? OR p.contact_number LIKE ? OR c.diagnosis LIKE ?
             ORDER BY p.patient_id DESC"
        );
        $like = "%$search%";
        $stmt->execute([$like, $like, $like]);
    } else {
        $stmt = $pdo->query(
            "SELECT p.*, c.doctor_name, c.consultation_date, c.diagnosis, c.treatment
             FROM patients p
             LEFT JOIN consultations c ON p.patient_id = c.patient_id
             ORDER BY p.patient_id DESC"
        );
    }
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


function getUser(PDO $pdo, int $id): ?array {
    $stmt = $pdo->prepare(
        "SELECT p.*, c.doctor_name, c.consultation_date, c.diagnosis, c.treatment
         FROM patients p
         LEFT JOIN consultations c ON p.patient_id = c.patient_id
         WHERE p.patient_id = ?"
    );
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row === false ? null : $row;
}

?>

