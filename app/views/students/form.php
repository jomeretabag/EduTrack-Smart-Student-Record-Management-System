<?php
$isUpdate = isset($student) && $student !== null;
$formAction = $isUpdate
    ? $baseUrl . '/students/update/' . $student['id']
    : $baseUrl . '/students/create';
$cancelUrl = $isUpdate
    ? $baseUrl . '/students/show/' . $student['id']
    : $baseUrl . '/students';
$old = $old ?? [];
$errors = $errors ?? [];
?>
<form method="post" action="<?= htmlspecialchars($formAction, ENT_QUOTES, 'UTF-8') ?>" class="panel-card form-card" novalidate>
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
    <div class="form-section">
        <h3>Personal Information</h3>
        <p>Required fields are marked with an asterisk.</p>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="first_name">First Name <span>*</span></label>
                <input id="first_name" name="first_name" class="form-control <?= isset($errors['first_name']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars((string) ($old['first_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" maxlength="100" required>
                <?php if (isset($errors['first_name'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['first_name'], ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="middle_name">Middle Name</label>
                <input id="middle_name" name="middle_name" class="form-control <?= isset($errors['middle_name']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars((string) ($old['middle_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" maxlength="100">
                <?php if (isset($errors['middle_name'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['middle_name'], ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="last_name">Last Name <span>*</span></label>
                <input id="last_name" name="last_name" class="form-control <?= isset($errors['last_name']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars((string) ($old['last_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" maxlength="100" required>
                <?php if (isset($errors['last_name'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['last_name'], ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="suffix">Suffix</label>
                <input id="suffix" name="suffix" class="form-control <?= isset($errors['suffix']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars((string) ($old['suffix'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" maxlength="20" placeholder="Jr., III, etc.">
                <?php if (isset($errors['suffix'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['suffix'], ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="sex">Sex <span>*</span></label>
                <select id="sex" name="sex" class="form-select <?= isset($errors['sex']) ? 'is-invalid' : '' ?>" required>
                    <option value="">Select sex</option>
                    <option value="Male" <?= ($old['sex'] ?? '') === 'Male' ? 'selected' : '' ?>>Male</option>
                    <option value="Female" <?= ($old['sex'] ?? '') === 'Female' ? 'selected' : '' ?>>Female</option>
                </select>
                <?php if (isset($errors['sex'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['sex'], ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="birth_day">Birth Date <span>*</span></label>
                <input id="birth_day" name="birth_day" type="date" class="form-control <?= isset($errors['birth_day']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars((string) ($old['birth_day'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" max="<?= date('Y-m-d') ?>" required>
                <?php if (isset($errors['birth_day'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['birth_day'], ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
            </div>
        </div>
    </div>
    <div class="form-actions">
        <a class="btn btn-light" href="<?= htmlspecialchars($cancelUrl, ENT_QUOTES, 'UTF-8') ?>">Cancel</a>
        <button class="btn btn-primary" type="submit"><i class="fa-solid fa-floppy-disk me-2"></i><?= $isUpdate ? 'Save Changes' : 'Save Student' ?></button>
    </div>
</form>
