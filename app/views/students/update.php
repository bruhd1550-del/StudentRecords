<?php
declare(strict_types=1);
?>
<section class="page-heading">
    <div>
        <div class="eyebrow">STUDENT DIRECTORY · RECORD #<?= e($studentId) ?></div>
        <h1>Edit student</h1>
        <p>Update this student's information.</p>
    </div>
    <a class="button button-outline" href="<?= e(Config::baseUrl()) ?>/students">← Back to records</a>
</section>
<?php require Config::appRoot() . '/app/views/students/student-form-fields.php'; ?>
