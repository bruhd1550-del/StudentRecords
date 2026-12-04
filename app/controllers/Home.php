<?php
declare(strict_types=1);

final class Home extends Controller
{
    public function index(): void
    {
        $students = new Student();
        $this->render('home', [
            'pageTitle' => 'Dashboard',
            'totalStudents' => $students->count(),
            'recentStudents' => $students->recent(),
        ]);
    }
}
