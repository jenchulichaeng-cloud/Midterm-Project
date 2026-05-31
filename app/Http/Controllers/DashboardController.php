<?php


namespace App\Http\Controllers;

use App\Models\Student;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStudents = Student::count();
        $totalCourses  = Student::distinct('course')->count('course');
        $averageAge    = round(Student::avg('age'));
        $byCourse      = Student::selectRaw('course, count(*) as total')
                            ->groupBy('course')->get();
        $byYear        = Student::selectRaw('year_level, count(*) as total')
                            ->groupBy('year_level')->get();

        return view('dashboard', compact(
            'totalStudents', 'totalCourses',
            'averageAge', 'byCourse', 'byYear'
        ));
    }
}