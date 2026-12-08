<?php

declare(strict_types=1);

class Students extends Controller
{
    public function index(): void
    {
        $search = trim((string) ($_GET['search'] ?? ''));
        $sex = (string) ($_GET['sex'] ?? '');
        $page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT) ?: 1;
        $perPage = 10;

        $studentModel = $this->model('Student');
        $result = $studentModel->search(substr($search, 0, 100), $sex, $page, $perPage);

        $this->view('students/index', [
            'baseUrl' => $GLOBALS['baseUrl'] ?? '',
            'csrfToken' => $this->csrfToken(),
            'activePage' => 'students',
            'pageTitle' => 'Student Management',
            'breadcrumbs' => [['label' => 'Student Records', 'active' => true]],
            'students' => $result['records'],
            'total' => $result['total'],
            'pages' => $result['pages'],
            'page' => max(1, min($page, $result['pages'])),
            'search' => $search,
            'sex' => $sex,
        ]);
    }

    public function create(): void
    {
        $this->view('students/create', [
            'baseUrl' => $GLOBALS['baseUrl'] ?? '',
            'csrfToken' => $this->csrfToken(),
            'activePage' => 'add-student',
            'pageTitle' => 'Add Student',
            'breadcrumbs' => [
                ['label' => 'Student Records', 'url' => '/students'],
                ['label' => 'Add Student', 'active' => true],
            ],
            'student' => null,
            'errors' => [],
            'old' => [],
        ]);
    }

    public function store(): void
    {
        if (!$this->verifyCsrf()) {
            $this->flash('Invalid or expired form submission.', 'danger');
            $this->redirect('/students/create');
        }

        $data = $this->collectData();
        $errors = $this->validateData($data);
        if ($errors) {
            $this->view('students/create', [
                'baseUrl' => $GLOBALS['baseUrl'] ?? '',
                'csrfToken' => $this->csrfToken(),
                'activePage' => 'add-student',
                'pageTitle' => 'Add Student',
                'breadcrumbs' => [
                    ['label' => 'Student Records', 'url' => '/students'],
                    ['label' => 'Add Student', 'active' => true],
                ],
                'student' => null,
                'errors' => $errors,
                'old' => $data,
            ]);
            return;
        }

        try {
            $this->model('Student')->create($data);
            $this->flash('Student registered successfully.');
            $this->redirect('/students');
        } catch (Throwable $error) {
            error_log('EduTrack create student error: ' . $error->getMessage());
            $this->flash('The student could not be saved. Please try again.', 'danger');
            $this->redirect('/students/create');
        }
    }

    public function show(string $id): void
    {
        if (!$this->isValidId($id)) {
            $this->redirect('/students');
        }
        $student = $this->model('Student')->find((int) $id);
        if (!$student) {
            http_response_code(404);
            $this->flash('Student record not found.', 'danger');
            $this->redirect('/students');
        }

        $this->view('students/show', [
            'baseUrl' => $GLOBALS['baseUrl'] ?? '',
            'csrfToken' => $this->csrfToken(),
            'activePage' => 'students',
            'pageTitle' => 'Student Profile',
            'breadcrumbs' => [
                ['label' => 'Student Records', 'url' => '/students'],
                ['label' => 'Student Profile', 'active' => true],
            ],
            'student' => $student,
        ]);
    }

    public function update(string $id): void
    {
        if (!$this->isValidId($id)) {
            $this->redirect('/students');
        }
        $student = $this->model('Student')->find((int) $id);
        if (!$student) {
            $this->flash('Student record not found.', 'danger');
            $this->redirect('/students');
        }

        $this->view('students/update', [
            'baseUrl' => $GLOBALS['baseUrl'] ?? '',
            'csrfToken' => $this->csrfToken(),
            'activePage' => 'students',
            'pageTitle' => 'Edit Student',
            'breadcrumbs' => [
                ['label' => 'Student Records', 'url' => '/students'],
                ['label' => 'Edit Student', 'active' => true],
            ],
            'student' => $student,
            'errors' => [],
            'old' => $student,
        ]);
    }

    public function storeUpdate(string $id): void
    {
        if (!$this->isValidId($id) || !$this->verifyCsrf()) {
            $this->flash('Invalid or expired form submission.', 'danger');
            $this->redirect('/students');
        }

        $studentModel = $this->model('Student');
        $student = $studentModel->find((int) $id);
        if (!$student) {
            $this->flash('Student record not found.', 'danger');
            $this->redirect('/students');
        }

        $data = $this->collectData();
        $errors = $this->validateData($data);
        if ($errors) {
            $this->view('students/update', [
                'baseUrl' => $GLOBALS['baseUrl'] ?? '',
                'csrfToken' => $this->csrfToken(),
                'activePage' => 'students',
                'pageTitle' => 'Edit Student',
                'breadcrumbs' => [
                    ['label' => 'Student Records', 'url' => '/students'],
                    ['label' => 'Edit Student', 'active' => true],
                ],
                'student' => $student,
                'errors' => $errors,
                'old' => $data,
            ]);
            return;
        }

        try {
            $studentModel->update((int) $id, $data);
            $this->flash('Student information updated successfully.');
            $this->redirect('/students/show/' . $id);
        } catch (Throwable $error) {
            error_log('EduTrack update student error: ' . $error->getMessage());
            $this->flash('The student could not be updated. Please try again.', 'danger');
            $this->redirect('/students/update/' . $id);
        }
    }

    public function delete(string $id): void
    {
        if (!$this->isValidId($id) || !$this->verifyCsrf()) {
            $this->flash('Invalid or expired delete request.', 'danger');
            $this->redirect('/students');
        }

        try {
            $this->model('Student')->delete((int) $id);
            $this->flash('Student record deleted successfully.');
        } catch (Throwable $error) {
            error_log('EduTrack delete student error: ' . $error->getMessage());
            $this->flash('The student could not be deleted. Please try again.', 'danger');
        }
        $this->redirect('/students');
    }

    private function collectData(): array
    {
        return [
            'first_name' => trim((string) ($_POST['first_name'] ?? '')),
            'middle_name' => trim((string) ($_POST['middle_name'] ?? '')),
            'last_name' => trim((string) ($_POST['last_name'] ?? '')),
            'suffix' => trim((string) ($_POST['suffix'] ?? '')),
            'sex' => trim((string) ($_POST['sex'] ?? '')),
            'birth_day' => trim((string) ($_POST['birth_day'] ?? '')),
        ];
    }

    private function validateData(array $data): array
    {
        $errors = [];
        if ($data['first_name'] === '') {
            $errors['first_name'] = 'First name is required.';
        } elseif (mb_strlen($data['first_name']) > 100) {
            $errors['first_name'] = 'First name must be 100 characters or fewer.';
        }
        if ($data['last_name'] === '') {
            $errors['last_name'] = 'Last name is required.';
        } elseif (mb_strlen($data['last_name']) > 100) {
            $errors['last_name'] = 'Last name must be 100 characters or fewer.';
        }
        if (!in_array($data['sex'], ['Male', 'Female'], true)) {
            $errors['sex'] = 'Sex is required.';
        }
        if ($data['birth_day'] === '') {
            $errors['birth_day'] = 'Birth date is required.';
        } else {
            $date = DateTimeImmutable::createFromFormat('Y-m-d', $data['birth_day']);
            $validDate = $date && $date->format('Y-m-d') === $data['birth_day'];
            if (!$validDate) {
                $errors['birth_day'] = 'Enter a valid birth date.';
            } elseif ($date > new DateTimeImmutable('today')) {
                $errors['birth_day'] = 'Birth date cannot be in the future.';
            }
        }
        if (mb_strlen($data['middle_name']) > 100) {
            $errors['middle_name'] = 'Middle name must be 100 characters or fewer.';
        }
        if (mb_strlen($data['suffix']) > 20) {
            $errors['suffix'] = 'Suffix must be 20 characters or fewer.';
        }
        return $errors;
    }
}
