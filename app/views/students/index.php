
<?php
?>
<section class="page-heading">
    <div>
        <div class="eyebrow">DIRECTORY</div>
        <h1>Student records</h1>
        <p>Browse, search, and manage student information.</p>
    </div>

    <a class="button button-primary" href="<?= e(Config::baseUrl()) ?>/students/create">
        <span>＋</span> Add student
    </a>
</section>

<section class="panel">
    <div class="panel-heading records-heading">
        <div>
            <h2>
                All students
                <span class="count-pill"><?= e(count($students)) ?></span>
            </h2>
            <p>
                <?= $search !== ''
                    ? 'Search results for “' . e($search) . '”'
                    : 'Student directory' ?>
            </p>
        </div>

        <form
            class="search-form"
            method="get"
            action="<?= e(Config::baseUrl()) ?>/students"
            role="search"
        >
            <label class="visually-hidden" for="student-search">
                Search students by name
            </label>

            <span class="search-symbol" aria-hidden="true">⌕</span>

            <input
                id="student-search"
                name="search"
                type="search"
                value="<?= e($search) ?>"
                placeholder="Search by name..."
            >

            <?php if ($search !== ''): ?>
                <a
                    class="clear-search"
                    href="<?= e(Config::baseUrl()) ?>/students"
                    aria-label="Clear search"
                >×</a>
            <?php endif; ?>

            <button type="submit" class="button button-small button-outline">
                Search
            </button>
        </form>
    </div>

    <?php if ($students === []): ?>

        <div class="empty-state">
            <div class="empty-icon">⌕</div>

            <h3>
                <?= $search !== ''
                    ? 'No matching students'
                    : 'No student records yet' ?>
            </h3>

            <p>
                <?= $search !== ''
                    ? 'Try another first, middle, or last name.'
                    : 'Add a student to start building your directory.' ?>
            </p>

            <?php if ($search === ''): ?>
                <a
                    class="button button-primary"
                    href="<?= e(Config::baseUrl()) ?>/students/create"
                >
                    Add student
                </a>
            <?php endif; ?>
        </div>

    <?php else: ?>

        <div class="table-responsive">
            <table class="table records-table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">Student</th>
                        <th scope="col">Sex</th>
                        <th scope="col">Birth date</th>
                        <th scope="col">Date added</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($students as $student): ?>
                        <?php
                        $fullName = trim(
                            $student['first_name'] . ' ' .
                            ($student['middle_name'] ?? '') . ' ' .
                            $student['last_name'] . ' ' .
                            ($student['suffix'] ?? '')
                        );

                        $initials = strtoupper(
                            substr($student['first_name'], 0, 1) .
                            substr($student['last_name'], 0, 1)
                        );
                        ?>

                        <tr>
                            <td>
                                <div class="student-cell">
                                    <span class="avatar">
                                        <?= e($initials) ?>
                                    </span>

                                    <span>
                                        <strong><?= e($fullName) ?></strong>
                                        <small>Record #<?= e($student['id']) ?></small>
                                    </span>
                                </div>
                            </td>

                            <td>
                                <span class="sex-badge">
                                    <?= e($student['sex']) ?>
                                </span>
                            </td>

                            <td>
                                <?= e(date('M j, Y', strtotime($student['birth_day']))) ?>
                            </td>

                            <td>
                                <?= e(date('M j, Y', strtotime($student['created_at']))) ?>
                            </td>

                            <td>
                                <div class="row-actions">
                                    <a
                                        class="row-link"
                                        href="<?= e(Config::baseUrl()) ?>/students/update/<?= e($student['id']) ?>"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        method="post"
                                        action="<?= e(Config::baseUrl()) ?>/students/delete/<?= e($student['id']) ?>"
                                        onsubmit="return confirm('Delete this student record? This action cannot be undone.');"
                                    >
                                        <input
                                            type="hidden"
                                            name="_csrf"
                                            value="<?= e($_SESSION['_csrf']) ?>"
                                        >

                                        <button
                                            class="row-link row-link-danger"
                                            type="submit"
                                        >
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    <?php endif; ?>
</section>
