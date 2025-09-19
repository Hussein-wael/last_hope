<x-app-layout>
	<div class="max-w-5xl mx-auto p-4">
		<h1 class="text-2xl font-bold mb-4">Browse Courses</h1>
		<div class="space-y-3">
			@foreach($courses as $course)
				<div class="border rounded p-3 flex justify-between">
					<div>
						<div class="font-semibold">{{ $course->title }}</div>
						<div class="text-gray-600">Instructor: {{ $course->instructor->name }}</div>
						<div class="text-gray-600">Capacity: {{ $course->max_students ?: 'Unlimited' }} | Enrolled: {{ $course->enrollments_count }}</div>
					</div>
					<form action="{{ route('courses.enroll', $course) }}" method="POST">
						@csrf
						<button class="bg-green-600 text-white px-3 py-1 rounded">Enroll</button>
					</form>
				</div>
			@endforeach
		</div>
		<div class="mt-4">{{ $courses->links() }}</div>
	</div>
</x-app-layout>
