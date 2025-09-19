<x-app-layout>
	<div class="max-w-7xl mx-auto p-6">
		<h1 class="text-2xl font-semibold text-gray-900 mb-6">Welcome back, {{ auth()->user()->name }} 👋</h1>

		<!-- Top stats -->
		<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
			<div class="bg-white rounded-xl shadow-sm p-5 border border-gray-200">
				<div class="text-sm text-gray-500">Courses Enrolled</div>
				<div class="mt-1 flex items-baseline gap-2">
					<div class="text-3xl font-bold text-blue-600">{{ $enrolledCount }}</div>
					<a href="{{ route('courses.index') }}" class="text-blue-600 text-sm hover:underline">Browse courses</a>
				</div>
			</div>
			<div class="bg-white rounded-xl shadow-sm p-5 border border-gray-200">
				<div class="text-sm text-gray-500">Overall Progress</div>
				<div class="mt-2">
					<div class="w-full bg-gray-100 h-3 rounded-full overflow-hidden">
						<div class="bg-blue-600 h-3 rounded-full" style="width: {{ $averageProgress }}%"></div>
					</div>
					<div class="mt-1 text-sm text-gray-600">{{ $averageProgress }}% complete</div>
				</div>
			</div>
			<div class="bg-white rounded-xl shadow-sm p-5 border border-gray-200">
				<div class="text-sm text-gray-500">Quick Links</div>
				<div class="mt-3 grid grid-cols-2 gap-3 text-sm">
					<a href="{{ route('student.dashboard') }}" class="flex items-center justify-center h-10 rounded-md border border-gray-200 hover:border-blue-400 hover:text-blue-600">Dashboard</a>
					<a href="{{ route('courses.index') }}" class="flex items-center justify-center h-10 rounded-md border border-gray-200 hover:border-blue-400 hover:text-blue-600">Browse</a>
					<a href="{{ route('profile.edit') }}" class="flex items-center justify-center h-10 rounded-md border border-gray-200 hover:border-blue-400 hover:text-blue-600">Settings</a>
					<a href="#" class="flex items-center justify-center h-10 rounded-md border border-gray-200 hover:border-blue-400 hover:text-blue-600">Support</a>
				</div>
			</div>
		</div>

		<!-- Main grid -->
		<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
			<!-- Enrolled courses -->
			<div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200">
				<div class="p-5 border-b border-gray-100 flex items-center justify-between">
					<h2 class="text-lg font-semibold text-gray-900">Your Courses</h2>
					<a href="{{ route('courses.index') }}" class="text-sm text-blue-600 hover:underline">Browse all</a>
				</div>
				<div class="p-5">
					@if($courses->isEmpty())
						<div class="text-gray-600 text-sm">You haven't enrolled in any courses yet.</div>
					@else
						<ul class="grid sm:grid-cols-2 gap-4">
							@foreach($courses as $course)
								<li class="border border-gray-200 rounded-lg p-4 hover:border-blue-300 transition">
									<div class="flex items-start justify-between">
										<div>
											<div class="font-medium text-gray-900">{{ $course->title }}</div>
											<div class="text-xs text-gray-500">Instructor: {{ $course->instructor->name }}</div>
										</div>
										<div class="text-xs text-gray-500">{{ optional($course->start_date)->format('Y-m-d') }}</div>
									</div>
									<div class="mt-3 h-2 bg-gray-100 rounded">
										<div class="h-2 bg-blue-500 rounded" style="width: 30%"></div>
									</div>
									<div class="mt-2 flex items-center justify-between text-sm">
										<span class="text-gray-600">Progress</span>
										<span class="text-gray-900 font-medium">30%</span>
									</div>
								</li>
							@endforeach
						</ul>
					@endif
				</div>
			</div>

			<!-- Side column -->
			<div class="space-y-6">
				<!-- Upcoming -->
				<div class="bg-white rounded-xl shadow-sm border border-gray-200">
					<div class="p-5 border-b border-gray-100"><h3 class="text-lg font-semibold text-gray-900">Upcoming</h3></div>
					<div class="p-5">
						@if($upcoming->isEmpty())
							<div class="text-sm text-gray-600">No upcoming items.</div>
						@else
							<ul class="space-y-3 text-sm">
								@foreach($upcoming as $c)
									<li class="flex items-center justify-between">
										<div>
											<div class="font-medium text-gray-900">{{ $c->title }}</div>
											<div class="text-gray-500">Starts {{ optional($c->start_date)->diffForHumans() }}</div>
										</div>
										<div class="text-xs px-2 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-200">Course</div>
									</li>
								@endforeach
							</ul>
						@endif
					</div>
				</div>

				<!-- Notifications -->
				<div class="bg-white rounded-xl shadow-sm border border-gray-200">
					<div class="p-5 border-b border-gray-100"><h3 class="text-lg font-semibold text-gray-900">Notifications</h3></div>
					<div class="p-5">
						@if($notifications->isEmpty())
							<div class="text-sm text-gray-600">You're all caught up 🎉</div>
						@else
							<ul class="space-y-3 text-sm">
								@foreach($notifications as $note)
									<li class="flex items-start gap-3"><span class="mt-1 h-2 w-2 rounded-full bg-blue-500"></span> <span>{{ $note }}</span></li>
								@endforeach
							</ul>
						@endif
					</div>
				</div>
			</div>
		</div>
	</div>
</x-app-layout>
