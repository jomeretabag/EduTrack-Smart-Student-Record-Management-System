<?php

declare(strict_types=1);

class Home extends Controller
{
    public function index(): void
    {
        $studentModel = $this->model('Student');
        $this->view('home', [
            'baseUrl' => $GLOBALS['baseUrl'] ?? '',
            'csrfToken' => $this->csrfToken(),
            'activePage' => 'dashboard',
            'pageTitle' => 'Dashboard',
            'breadcrumbs' => [['label' => 'Dashboard', 'active' => true]],
            'totalStudents' => $studentModel->total(),
            'maleStudents' => $studentModel->countBySex('Male'),
            'femaleStudents' => $studentModel->countBySex('Female'),
            'recentStudents' => $studentModel->recent(5),
            'monthlyRegistrations' => $studentModel->monthlyRegistrations(6),
        ]);
    }
}
