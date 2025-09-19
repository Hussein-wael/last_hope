<x-app-layout>
	<div class="max-w-5xl mx-auto p-4">
		<h1 class="text-2xl font-bold mb-4">My Courses</h1>
		<a href="{{ route('instructor.courses.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Add Course</a>
		<div class="mt-4 space-y-2">
			@foreach($courses as $course)
				<div class="border rounded p-3 flex justify-between">
					<div>
						<div class="font-semibold">{{ $course->title }}</div>
						<div class="text-gray-600">Starts: {{ optional($course->start_date)->format('Y-m-d') ?? '-' }}</div>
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
			@endforeach
		</div>
		<div class="mt-4">{{ $courses->links() }}</div>
	</div>
</x-app-layout>
