<?php
require 'config.php';
require 'insert.php';
require 'update.php';
require 'delete.php';
require 'select.php';

$editUser = null;


if (isset($_GET['edit'])) {
    $editUser = getUser($pdo, (int)$_GET['edit']);
}


if (isset($_GET['delete'])) {
    deleteUser($pdo, (int)$_GET['delete']);
    header("Location: landing.php?msg=deleted");
    exit;
}


if (isset($_POST['add'])) {
    $patient_id        = (int)($_POST['patient_id'] ?? 0);
    $doctor_name       = trim($_POST['doctor_name']);
    $consultation_date = trim($_POST['consultation_date']);
    $diagnosis         = trim($_POST['diagnosis']);
    $treatment         = trim($_POST['treatment']);

    if ($patient_id > 0) {
        insertConsultation($pdo, $patient_id, $doctor_name, $consultation_date ?: date('Y-m-d'), $diagnosis, $treatment);
    }

    header("Location: landing.php?msg=added");
    exit;
}


if (isset($_POST['update'])) {
    $patient_id        = (int)$_POST['patient_id'];
    $doctor_name       = trim($_POST['doctor_name']);
    $consultation_date = trim($_POST['consultation_date']);
    $diagnosis         = trim($_POST['diagnosis']);
    $treatment         = trim($_POST['treatment']);

    updateConsultation($pdo, $patient_id, $doctor_name, $consultation_date ?: date('Y-m-d'), $diagnosis, $treatment);

    header("Location: landing.php?msg=updated");
    exit;
}


$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$users  = getUsers($pdo, $search);
$msg    = $_GET['msg'] ?? '';


$patients = [];
foreach ($users as $u) {
    if (!isset($patients[$u['patient_id']])) {
        $patients[$u['patient_id']] = $u['full_name'] ?? '';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HealthCare Consultations</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">

  
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0"> Consultations</h2>
        <a href="landing2.php" class="btn btn-outline-primary">👤 Manage Patients</a>
    </div>

    <?php if ($msg === 'added'): ?>
        <div class="alert alert-success">Consultation added successfully.</div>
    <?php elseif ($msg === 'updated'): ?>
        <div class="alert alert-info">Consultation updated successfully.</div>
    <?php elseif ($msg === 'deleted'): ?>
        <div class="alert alert-danger">Consultation deleted.</div>
    <?php endif; ?>

    <div class="card mb-4 shadow-sm">
        <div class="card-header <?= $editUser ? 'bg-warning' : 'bg-primary text-white' ?>">
            <?= $editUser ? 'Edit Consultation' : 'Add Consultation' ?>
        </div>
        <div class="card-body">
            <form method="POST" action="landing.php<?= $editUser ? '?edit='.$editUser['patient_id'] : '' ?>">
                <?php if ($editUser): ?>
                    <input type="hidden" name="patient_id" value="<?= $editUser['patient_id'] ?>">
                <?php endif; ?>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Patient</label>
                        <select name="patient_id" class="form-select" <?= $editUser ? 'disabled' : 'required' ?>>
                            <option value="">Select patient</option>
                            <?php foreach ($patients as $pid => $pname): ?>
                                <option value="<?= $pid ?>" <?= ($editUser && $editUser['patient_id'] == $pid) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($pname) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Doctor Name</label>
                        <input type="text" name="doctor_name" class="form-control" required
                            value="<?= $editUser ? htmlspecialchars($editUser['doctor_name']) : '' ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Consultation Date</label>
                        <input type="date" name="consultation_date" class="form-control"
                            value="<?= $editUser ? htmlspecialchars($editUser['consultation_date']) : date('Y-m-d') ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Diagnosis</label>
                        <input type="text" name="diagnosis" class="form-control"
                            value="<?= $editUser ? htmlspecialchars($editUser['diagnosis']) : '' ?>">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Treatment</label>
                        <input type="text" name="treatment" class="form-control"
                            value="<?= $editUser ? htmlspecialchars($editUser['treatment']) : '' ?>">
                    </div>
                </div>

                <div class="mt-3">
                    <?php if ($editUser): ?>
                        <button type="submit" name="update" class="btn btn-warning">Update</button>
                        <a href="landing.php" class="btn btn-secondary">Cancel</a>
                    <?php else: ?>
                        <button type="submit" name="add" class="btn btn-success">Add Consultation</button>
                        <button type="reset" class="btn btn-outline-secondary">Clear</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">Consultation Records</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Patient</th>
                            <th>Doctor</th>
                            <th>Date</th>
                            <th>Diagnosis</th>
                            <th>Treatment</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($users)): ?>
                            <tr><td colspan="7" class="text-center text-muted">No records found.</td></tr>
                        <?php else: ?>
                            <?php foreach ($users as $u): ?>
                                <tr>
                                    <td><?= $u['patient_id'] ?></td>
                                    <td><?= htmlspecialchars($u['full_name'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($u['doctor_name'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($u['consultation_date'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($u['diagnosis'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($u['treatment'] ?? '') ?></td>
                                    <td>
                                        <a href="?edit=<?= $u['patient_id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                                        <a href="?delete=<?= $u['patient_id'] ?>" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Delete this record?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
</body>
</html>