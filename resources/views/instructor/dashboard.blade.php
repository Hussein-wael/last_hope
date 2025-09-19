<x-app-layout>
	<div class="max-w-5xl mx-auto p-4">
		<h1 class="text-2xl font-bold mb-4">Instructor Dashboard</h1>
		<a href="{{ route('instructor.courses.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Add Course</a>
		@if(session('status'))
			<div class="mt-4 text-green-700">{{ session('status') }}</div>
		@endif
		<div class="mt-6 space-y-4">
			@forelse($courses as $course)
				<div class="border rounded p-4">
					<div class="flex justify-between">
						<div>
							<h2 class="text-xl font-semibold">{{ $course->title }}</h2>
							<p class="text-gray-600">Starts: {{ optional($course->start_date)->format('Y-m-d') ?? '-' }}</p>
							<p class="text-gray-600">Capacity: {{ $course->max_students ?: 'Unlimited' }}</p>
						</div>
						<div class="space-x-2">
							<a href="{{ route('instructor.courses.edit', $course) }}" class="text-blue-600">Edit</a>
							<form action="{{ route('instructor.courses.destroy', $course) }}" method="POST" class="inline">
								@csrf
								@method('DELETE')
								<button type="submit" class="text-red-600" onclick="return confirm('Delete course?')">Delete</button>
							</form>
						</div>
					</div>
					<div class="mt-3">
						<h3 class="font-semibold">Enrolled Students ({{ $course->students->count() }})</h3>
						<ul class="list-disc ml-6">
							@forelse($course->students as $student)
								<li>{{ $student->name }} ({{ $student->email }})</li>
							@empty
								<li>No students enrolled yet.</li>
							@endforelse
						</ul>
					</div>
				</div>
			@empty
				<p>No courses yet.</p>
			@endforelse
		</div>
	</div>
</x-app-layout>
