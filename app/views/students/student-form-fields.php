<?php
declare(strict_types=1);

$isEditing = isset($studentId);
$formAction = Config::baseUrl() . ($isEditing ? '/students/update/' . (int) $studentId : '/students/create');
?>
<section class="panel form-panel">
    <?php if ($errors !== []): ?>
        <div class="form-errors" role="alert">
            <strong>Please review the highlighted information.</strong>
            <ul class="mb-0 mt-2"><?php foreach (array_unique($errors) as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul>
        </div>
    <?php endif; ?>
    <form method="post" action="<?= e($formAction) ?>" class="student-form" novalidate>
        <input type="hidden" name="_csrf" value="<?= e($_SESSION['_csrf']) ?>">
        <div class="form-section-title">Personal information</div>
        <div class="form-grid">
            <?php foreach (['first_name' => ['First name', true], 'middle_name' => ['Middle name', false], 'last_name' => ['Last name', true], 'suffix' => ['Suffix', false]] as $field => [$label, $required]): ?>
                <div class="field-group">
                    <label for="<?= e($field) ?>"><?= e($label) ?><?= $required ? ' <span>*</span>' : '' ?></label>
                    <input type="text" id="<?= e($field) ?>" name="<?= e($field) ?>" maxlength="<?= $field === 'suffix' ? '20' : '100' ?>" value="<?= e($student[$field] ?? '') ?>" <?= $required ? 'required' : '' ?> autocomplete="off" class="<?= isset($errors[$field]) ? 'field-invalid' : '' ?>" <?= isset($errors[$field]) ? 'aria-invalid="true"' : '' ?>>
                    <?php if ($field === 'middle_name' || $field === 'suffix'): ?><small>Optional</small><?php endif; ?>
                    <?php if (isset($errors[$field])): ?><small class="field-error"><?= e($errors[$field]) ?></small><?php endif; ?>
                </div>
            <?php endforeach; ?>
            <div class="field-group">
                <label for="sex">Sex <span>*</span></label>
                <select id="sex" name="sex" required class="<?= isset($errors['sex']) ? 'field-invalid' : '' ?>">
                    <option value="">Select sex</option>
                    <option value="Male" <?= ($student['sex'] ?? '') === 'Male' ? 'selected' : '' ?>>Male</option>
                    <option value="Female" <?= ($student['sex'] ?? '') === 'Female' ? 'selected' : '' ?>>Female</option>
                </select>
                <?php if (isset($errors['sex'])): ?><small class="field-error"><?= e($errors['sex']) ?></small><?php endif; ?>
            </div>
            <div class="field-group">
                <label for="birth_day">Birth date <span>*</span></label>
                <input type="date" id="birth_day" name="birth_day" value="<?= e($student['birth_day'] ?? '') ?>" max="<?= e(date('Y-m-d')) ?>" required class="<?= isset($errors['birth_day']) ? 'field-invalid' : '' ?>">
                <?php if (isset($errors['birth_day'])): ?><small class="field-error"><?= e($errors['birth_day']) ?></small><?php endif; ?>
            </div>
        </div>
        <div class="form-actions">
            <a class="button button-outline" href="<?= e(Config::baseUrl()) ?>/students">Cancel</a>
            <button class="button button-primary" type="submit"><?= $isEditing ? 'Save changes' : 'Add student record' ?></button>
        </div>
    </form>
</section>
