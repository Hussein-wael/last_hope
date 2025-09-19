<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
	public function index()
	{
		$courses = Course::with(['students'])
			->where('instructor_id', auth()->id())
			->latest()
			->get();

		return view('instructor.dashboard', compact('courses'));
	}
}
