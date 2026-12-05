
<?php
?>
<section class="page-heading">
    <div>
        <div class="eyebrow">OVERVIEW</div>
        <h1>Dashboard</h1>
        <p>Welcome back. Here is a summary of your student records.</p>
    </div>
    <a class="button button-primary" href="<?= e(Config::baseUrl()) ?>/students/create">
        <span>＋</span> Add student
    </a>
</section>

<section class="stats-grid" aria-label="Student summary">

    <article class="stat-card">
        <div class="stat-top">
            <span class="stat-label">Total students</span>
            <span class="stat-icon">♙</span>
        </div>
        <div class="stat-value"><?= e($totalStudents) ?></div>
        <div class="stat-note">All registered student records</div>
    </article>

    <article class="stat-card stat-card-accent">
        <div class="stat-top">
            <span class="stat-label">Male students</span>
            <span class="stat-icon">♂</span>
        </div>
        <div class="stat-value"><?= e($maleStudents) ?></div>
        <div class="stat-note">Registered male students</div>
    </article>

    <article class="stat-card">
        <div class="stat-top">
            <span class="stat-label">Female students</span>
            <span class="stat-icon">♀</span>
        </div>
        <div class="stat-value"><?= e($femaleStudents) ?></div>
        <div class="stat-note">Registered female students</div>
    </article>

    <article class="stat-card">
        <div class="stat-top">
            <span class="stat-label">Recent records</span>
            <span class="stat-icon">↗</span>
        </div>
        <div class="stat-value"><?= e($recentRecords) ?></div>
        <div class="stat-note">Students registered today</div>
    </article>

</section>

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Recent students</h2>
            <p>Your latest student records</p>
        </div>
        <a class="text-link" href="<?= e(Config::baseUrl()) ?>/students">
            View all records <span>→</span>
        </a>
    </div>

    <?php if ($recentStudents === []): ?>
        <div class="empty-state">
            <div class="empty-icon">♙</div>
            <h3>No student records yet</h3>
            <p>Add your first student record to get started.</p>
            <a class="button button-primary" href="<?= e(Config::baseUrl()) ?>/students/create">
                Add first student
            </a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table records-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Sex</th>
                        <th>Birth date</th>
                        <th>Date added</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentStudents as $student): ?>
                        <tr>
                            <td>
                                <div class="student-cell">
                                    <span class="avatar">
                                        <?= e(strtoupper(substr($student['first_name'], 0, 1) . substr($student['last_name'], 0, 1))) ?>
                                    </span>
                                    <span>
                                        <strong>
                                            <?= e(trim($student['first_name'] . ' ' . ($student['middle_name'] ?? '') . ' ' . $student['last_name'] . ' ' . ($student['suffix'] ?? ''))) ?>
                                        </strong>
                                        <small>Record #<?= e($student['id']) ?></small>
                                    </span>
                                </div>
                            </td>
                            <td><?= e($student['sex']) ?></td>
                            <td><?= e(date('M j, Y', strtotime($student['birth_day']))) ?></td>
                            <td><?= e(date('M j, Y', strtotime($student['created_at']))) ?></td>
                            <td>
                                <a class="row-link" href="<?= e(Config::baseUrl()) ?>/students/update/<?= e($student['id']) ?>">
                                    Edit
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
