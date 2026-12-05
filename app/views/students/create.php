<?php
declare(strict_types=1);
?>
<section class="page-heading">
    <div>
        <div class="eyebrow">STUDENT DIRECTORY</div>
        <h1>Add student</h1>
        <p>Enter the student's information below.</p>
    </div>
    <a class="button button-outline" href="<?= e(Config::baseUrl()) ?>/students">← Back to records</a>
</section>
<?php require Config::appRoot() . '/app/views/students/student-form-fields.php'; ?>
