<?php
declare(strict_types=1);

final class Students extends Controller
{
    public function index(): void
    {
        $search = isset($_GET['search']) && is_string($_GET['search'])
            ? trim($_GET['search'])
            : '';
        $this->render('students/index', [
            'pageTitle' => 'Student records',
            'students' => (new Student())->all($search),
            'search' => $search,
        ]);
    }

    public function create(): void
    {
        $student = $this->emptyStudent();

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $this->verifyCsrf();
            $student = $this->formValues();
            $errors = $this->validate($student);

            if ($errors === []) {
                (new Student())->create($student);
                $this->flash('success', 'Student record added successfully.');
                $this->redirect('/students');
            }

            $this->render('students/create', [
                'pageTitle' => 'Add student',
                'student' => $student,
                'errors' => $errors,
            ], 422);
            return;
        }

        $this->render('students/create', [
            'pageTitle' => 'Add student',
            'student' => $student,
            'errors' => [],
        ]);
    }

    public function update(string $id): void
    {
        $studentModel = new Student();
        $existing = $studentModel->find((int) $id);

        if ($existing === null) {
            $this->notFound();
            return;
        }

        $student = $existing;
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $this->verifyCsrf();
            $student = $this->formValues();
            $errors = $this->validate($student);

            if ($errors === []) {
                if (!$studentModel->update((int) $id, $student)) {
                    $this->notFound();
                    return;
                }
                $this->flash('success', 'Student record updated successfully.');
                $this->redirect('/students');
            }

            $this->render('students/update', [
                'pageTitle' => 'Edit student',
                'student' => $student,
                'studentId' => (int) $id,
                'errors' => $errors,
            ], 422);
            return;
        }

        $this->render('students/update', [
            'pageTitle' => 'Edit student',
            'student' => $student,
            'studentId' => (int) $id,
            'errors' => [],
        ]);
    }

    public function delete(string $id): void
    {
        $this->verifyCsrf();

        if (!(new Student())->delete((int) $id)) {
            $this->notFound();
            return;
        }

        $this->flash('success', 'Student record deleted successfully.');
        $this->redirect('/students');
    }

    private function emptyStudent(): array
    {
        return [
            'first_name' => '',
            'middle_name' => '',
            'last_name' => '',
            'suffix' => '',
            'sex' => '',
            'birth_day' => '',
        ];
    }

    private function formValues(): array
    {
        $values = [];
        foreach (array_keys($this->emptyStudent()) as $field) {
            $value = $_POST[$field] ?? '';
            $values[$field] = is_string($value) ? trim($value) : '';
        }
        return $values;
    }

    private function validate(array $student): array
    {
        $errors = [];
        foreach (['first_name' => 100, 'middle_name' => 100, 'last_name' => 100, 'suffix' => 20] as $field => $maxLength) {
            $length = preg_match_all('/./us', $student[$field]);
            if ($length === false || $length > $maxLength) {
                $errors[$field] = 'This field must be ' . $maxLength . ' characters or fewer.';
            }
        }

        if ($student['first_name'] === '') {
            $errors['first_name'] = 'First name is required.';
        }
        if ($student['last_name'] === '') {
            $errors['last_name'] = 'Last name is required.';
        }
        if (!in_array($student['sex'], ['Male', 'Female'], true)) {
            $errors['sex'] = 'Choose Male or Female.';
        }

        $birthDay = $student['birth_day'];
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $birthDay);
        $dateErrors = DateTimeImmutable::getLastErrors();
        if (
            $birthDay === ''
            || $date === false
            || ($dateErrors !== false && ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0))
            || ($date !== false && $date->format('Y-m-d') !== $birthDay)
            || ($date !== false && (int) $date->format('Y') < 1000)
            || ($date !== false && $date > new DateTimeImmutable('today'))
        ) {
            $errors['birth_day'] = 'Enter a valid birth date that is not in the future.';
        }

        return $errors;
    }

    private function verifyCsrf(): void
    {
        $submitted = $_POST['_csrf'] ?? '';
        $expected = $_SESSION['_csrf'] ?? '';
        if (!is_string($submitted) || !is_string($expected) || $expected === '' || !hash_equals($expected, $submitted)) {
            http_response_code(400);
            $pageTitle = 'Invalid request';
            $errorCode = 400;
            require Config::appRoot() . '/app/views/error.php';
            exit;
        }
    }

    private function notFound(): void
    {
        $this->render('error', ['pageTitle' => 'Student not found', 'errorCode' => 404], 404);
    }
}
