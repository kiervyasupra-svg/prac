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
    header("Location: landing2.php?msg=deleted");
    exit;
}


if (isset($_POST['add'])) {
    $full_name = trim($_POST['full_name']);
    $age       = (int)trim($_POST['age']);
    $gender    = trim($_POST['gender']);
    $contact   = trim($_POST['contact']);

    insertPatient($pdo, $full_name, $age, $gender, $contact);
    header("Location: landing2.php?msg=added");
    exit;
}


if (isset($_POST['update'])) {
    $users_id  = (int)$_POST['users_id'];
    $full_name = trim($_POST['full_name']);
    $age       = (int)trim($_POST['age']);
    $gender    = trim($_POST['gender']);
    $contact   = trim($_POST['contact']);

    updatePatient($pdo, $users_id, $full_name, $age, $gender, $contact);
    header("Location: landing2.php?msg=updated");
    exit;
}

$search     = isset($_GET['search']) ? trim($_GET['search']) : '';
$users      = getUsers($pdo, $search);
$totalUsers = count($users);
$msg        = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HealthCare Patients</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">


    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0"> Patients</h2>
        <a href="landing.php" class="btn btn-outline-success"> Manage Consultations</a>
    </div>


    <?php if ($msg === 'added'): ?>
        <div class="alert alert-success">Patient added successfully.</div>
    <?php elseif ($msg === 'updated'): ?>
        <div class="alert alert-info">Patient updated successfully.</div>
    <?php elseif ($msg === 'deleted'): ?>
        <div class="alert alert-danger">Patient deleted.</div>
    <?php endif; ?>


    <div class="card mb-4 shadow-sm">
        <div class="card-header <?= $editUser ? 'bg-warning' : 'bg-primary text-white' ?>">
            <?= $editUser ? 'Edit Patient #'.htmlspecialchars($editUser['patient_id']) : 'Add Patient' ?>
        </div>
        <div class="card-body">
            <form method="POST" action="landing2.php<?= $editUser ? '?edit='.$editUser['patient_id'] : '' ?>">
                <?php if ($editUser): ?>
                    <input type="hidden" name="users_id" value="<?= $editUser['patient_id'] ?>">
                <?php endif; ?>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="full_name" class="form-control" required
                            placeholder="e.g. Juan dela Cruz"
                            value="<?= $editUser ? htmlspecialchars($editUser['full_name'] ?? '') : '' ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Age</label>
                        <input type="number" name="age" class="form-control" required min="0" max="120"
                            placeholder="e.g. 34"
                            value="<?= $editUser ? htmlspecialchars($editUser['age'] ?? '') : '' ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-select" required>
                            <option value="">Select</option>
                            <option value="M" <?= ($editUser && ($editUser['gender'] ?? '') === 'M') ? 'selected' : '' ?>>Male</option>
                            <option value="F" <?= ($editUser && ($editUser['gender'] ?? '') === 'F') ? 'selected' : '' ?>>Female</option>
                            <option value="O" <?= ($editUser && ($editUser['gender'] ?? '') === 'O') ? 'selected' : '' ?>>Other</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Contact Number</label>
                        <input type="text" name="contact" class="form-control" required
                            placeholder="e.g. 09171234567"
                            value="<?= $editUser ? htmlspecialchars($editUser['contact_number'] ?? '') : '' ?>">
                    </div>
                </div>

                <div class="mt-3">
                    <?php if ($editUser): ?>
                        <button type="submit" name="update" class="btn btn-warning">Save Changes</button>
                        <a href="landing2.php" class="btn btn-secondary">Cancel</a>
                    <?php else: ?>
                        <button type="submit" name="add" class="btn btn-success">Add Patient</button>
                        <button type="reset" class="btn btn-outline-secondary">Clear</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <form method="GET" action="landing2.php" class="d-flex gap-2 mb-3">
        <input type="text" name="search" class="form-control" placeholder="Search name or contact…"
            value="<?= htmlspecialchars($search) ?>">
        <button type="submit" class="btn btn-outline-secondary">Search</button>
        <?php if ($search): ?>
            <a href="landing2.php" class="btn btn-outline-danger">Clear</a>
        <?php endif; ?>
    </form>

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            Patient Records <span class="badge bg-secondary ms-1"><?= $totalUsers ?></span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-striped mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>#ID</th>
                            <th>Full Name</th>
                            <th>Age</th>
                            <th>Gender</th>
                            <th>Contact</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($users)): ?>
                            <tr><td colspan="6" class="text-center text-muted py-3">No records found.</td></tr>
                        <?php else: ?>
                            <?php foreach ($users as $u): ?>
                                <tr>
                                    <td>#<?= str_pad($u['patient_id'], 3, '0', STR_PAD_LEFT) ?></td>
                                    <td><?= htmlspecialchars($u['full_name'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($u['age'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($u['gender'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($u['contact_number'] ?? '') ?></td>
                                    <td>
                                        <a href="?edit=<?= $u['patient_id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                                        <a href="?delete=<?= $u['patient_id'] ?>" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Delete this patient and all their consultations?')">Delete</a>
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