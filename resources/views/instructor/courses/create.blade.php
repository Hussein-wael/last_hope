<x-app-layout>
	<div class="max-w-3xl mx-auto p-4">
		<h1 class="text-2xl font-bold mb-4">Add Course</h1>
		<form method="POST" action="{{ route('instructor.courses.store') }}" class="space-y-4">
			@csrf
			<div>
				<label class="block">Title</label>
				<input type="text" name="title" value="{{ old('title') }}" class="border rounded w-full p-2" required>
				@error('title')<div class="text-red-600">{{ $message }}</div>@enderror
			</div>
			<div>
				<label class="block">Description</label>
				<textarea name="description" class="border rounded w-full p-2">{{ old('description') }}</textarea>
				@error('description')<div class="text-red-600">{{ $message }}</div>@enderror
			</div>
			<div>
				<label class="block">Start Date</label>
				<input type="date" name="start_date" value="{{ old('start_date') }}" class="border rounded w-full p-2">
				@error('start_date')<div class="text-red-600">{{ $message }}</div>@enderror
			</div>
			<div>
				<label class="block">Max Students (0 = unlimited)</label>
				<input type="number" name="max_students" value="{{ old('max_students', 0) }}" min="0" class="border rounded w-full p-2" required>
				@error('max_students')<div class="text-red-600">{{ $message }}</div>@enderror
			</div>
			<button class="bg-blue-600 text-white px-4 py-2 rounded">Create</button>
		</form>
	</div>
</x-app-layout>
