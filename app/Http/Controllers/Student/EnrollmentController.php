<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
	public function store(Request $request, Course $course)
	{
		$user = $request->user();

		// Already enrolled?
		$already = Enrollment::where('user_id', $user->id)->where('course_id', $course->id)->exists();
		if ($already) {
			return back()->with('status', 'You are already enrolled.');
		}

		// Capacity check (0 means unlimited)
		$enrolledCount = $course->enrollments()->count();
		if ($course->max_students > 0 && $enrolledCount >= $course->max_students) {
			return back()->withErrors(['course' => 'Course is full.']);
		}

		Enrollment::create([
			'user_id' => $user->id,
			'course_id' => $course->id,
		]);

		return redirect()->route('student.dashboard')->with('status', 'Enrolled successfully.');
	}
}
