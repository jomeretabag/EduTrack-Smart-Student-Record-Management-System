<?php
$name = trim($student['first_name'] . ' ' . ($student['middle_name'] ? $student['middle_name'] . ' ' : '') . $student['last_name'] . ($student['suffix'] ? ' ' . $student['suffix'] : ''));
$initial = strtoupper(substr($student['first_name'], 0, 1) . substr($student['last_name'], 0, 1));
?>
<main class="main-content">
    <div class="container-fluid">
        <div class="page-heading">
            <div><p class="eyebrow">STUDENT PROFILE</p><h2>Student Details</h2></div>
            <div class="d-flex gap-2">
                <a class="btn btn-light" href="<?= htmlspecialchars($baseUrl . '/students', ENT_QUOTES, 'UTF-8') ?>"><i class="fa-solid fa-arrow-left me-2"></i>Back to List</a>
                <a class="btn btn-primary" href="<?= htmlspecialchars($baseUrl . '/students/update/' . $student['id'], ENT_QUOTES, 'UTF-8') ?>"><i class="fa-solid fa-pen me-2"></i>Edit Student</a>
            </div>
        </div>

        <div class="profile-layout">
            <div class="panel-card profile-summary">
                <div class="profile-avatar"><?= htmlspecialchars($initial, ENT_QUOTES, 'UTF-8') ?></div>
                <h3><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></h3>
                <span class="student-id">ST-<?= str_pad((string) $student['id'], 5, '0', STR_PAD_LEFT) ?></span>
                <span class="sex-badge <?= strtolower($student['sex']) ?> mt-3"><?= htmlspecialchars($student['sex'], ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <div class="panel-card profile-details">
                <div class="panel-header"><div><p class="eyebrow">INFORMATION</p><h3>Personal Details</h3></div></div>
                <div class="details-grid">
                    <div><small>Student ID</small><strong>ST-<?= str_pad((string) $student['id'], 5, '0', STR_PAD_LEFT) ?></strong></div>
                    <div><small>Complete Name</small><strong><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></strong></div>
                    <div><small>Sex</small><strong><?= htmlspecialchars($student['sex'], ENT_QUOTES, 'UTF-8') ?></strong></div>
                    <div><small>Birth Date</small><strong><?= htmlspecialchars(date('F d, Y', strtotime($student['birth_day'])), ENT_QUOTES, 'UTF-8') ?></strong></div>
                    <div><small>Date Registered</small><strong><?= htmlspecialchars(date('F d, Y h:i A', strtotime($student['created_at'])), ENT_QUOTES, 'UTF-8') ?></strong></div>
                    <div><small>Last Updated</small><strong><?= htmlspecialchars(date('F d, Y h:i A', strtotime($student['updated_at'])), ENT_QUOTES, 'UTF-8') ?></strong></div>
                </div>
            </div>
        </div>
    </div>
</main>
