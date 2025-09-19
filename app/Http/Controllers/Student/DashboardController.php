<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
	public function index()
	{
        $user = auth()->user();
        $courses = $user->enrolledCourses()
            ->with('instructor')
            ->orderBy('start_date')
            ->get();

        $enrolledCount = $courses->count();

        // Placeholder overall progress (if no progress system yet)
        $averageProgress =  $enrolledCount > 0 ? 35 : 0; // demo value until progress feature exists

        $upcoming = $courses
            ->filter(fn ($c) => $c->start_date && $c->start_date->isFuture())
            ->sortBy('start_date')
            ->take(5)
            ->values();

        $notifications = collect([]); // hook for future messages/announcements

        return view('student.dashboard', compact('courses', 'enrolledCount', 'averageProgress', 'upcoming', 'notifications'));
	}
}
