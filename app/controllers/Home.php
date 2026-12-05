
<?php

final class Home extends Controller
{
    public function index(): void
    {
        $students = new Student();
        $statistics = $students->statistics();

        $this->render('home', [
            'pageTitle' => 'Dashboard',
            'totalStudents' => (int) ($statistics['total_students'] ?? 0),
            'maleStudents' => (int) ($statistics['male_students'] ?? 0),
            'femaleStudents' => (int) ($statistics['female_students'] ?? 0),
            'recentRecords' => (int) ($statistics['recent_records'] ?? 0),
            'recentStudents' => $students->recent(),
        ]);
    }
}
