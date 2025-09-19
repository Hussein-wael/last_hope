<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
	public function index()
	{
		$courses = Course::where('instructor_id', auth()->id())->latest()->paginate(10);
		return view('instructor.courses.index', compact('courses'));
	}

	public function create()
	{
		return view('instructor.courses.create');
	}

	public function store(Request $request)
	{
		$data = $request->validate([
			'title' => ['required', 'string', 'max:255'],
			'description' => ['nullable', 'string'],
			'start_date' => ['nullable', 'date'],
			'max_students' => ['required', 'integer', 'min:0'],
		]);

		$data['instructor_id'] = auth()->id();

		Course::create($data);

		return redirect()->route('instructor.dashboard')->with('status', 'Course created.');
	}

	public function edit(Course $course)
	{
		$this->authorizeCourse($course);
		return view('instructor.courses.edit', compact('course'));
	}

	public function update(Request $request, Course $course)
	{
		$this->authorizeCourse($course);

		$data = $request->validate([
			'title' => ['required', 'string', 'max:255'],
			'description' => ['nullable', 'string'],
			'start_date' => ['nullable', 'date'],
			'max_students' => ['required', 'integer', 'min:0'],
		]);

		$course->update($data);
		return redirect()->route('instructor.dashboard')->with('status', 'Course updated.');
	}

	public function destroy(Course $course)
	{
		$this->authorizeCourse($course);
		$course->delete();
		return redirect()->route('instructor.dashboard')->with('status', 'Course deleted.');
	}

	private function authorizeCourse(Course $course): void
	{
		abort_if($course->instructor_id !== auth()->id(), 403);
	}
}
