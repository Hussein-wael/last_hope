<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CourseBrowseController extends Controller
{
	public function index()
	{
		$courses = Course::with('instructor')
			->withCount('enrollments')
			->where(function ($q) {
				$q->where('max_students', 0)
					->orWhereRaw('(select count(*) from enrollments where enrollments.course_id = courses.id) < max_students');
			})
			->orderBy('start_date')
			->paginate(10);

		return view('student.courses.index', compact('courses'));
	}
}
