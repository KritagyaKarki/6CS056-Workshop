<x-layouts.app title="Course Details">
    <div class="mx-auto w-full max-w-3xl">
        <h1 class="mb-6 text-2xl font-bold">Course Details</h1>

        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <p class="text-sm text-slate-500">ID</p>
                    <p class="mt-1 font-medium text-slate-900">{{ $course->id }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Name</p>
                    <p class="mt-1 font-medium text-slate-900">{{ $course->name }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-sm text-slate-500">Description</p>
                    <p class="mt-1 font-medium text-slate-900">{{ $course->description }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Duration</p>
                    <p class="mt-1 font-medium text-slate-900">{{ $course->duration }} weeks</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Fee</p>
                    <p class="mt-1 font-medium text-slate-900">{{ number_format($course->fee, 2) }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Difficulty</p>
                    <p class="mt-1 font-medium text-slate-900">{{ $course->difficulty }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Active</p>
                    <p class="mt-1 font-medium text-slate-900">{{ $course->is_active ? 'Yes' : 'No' }}</p>
                </div>
            </div>

            <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('courses.index') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">Back to Courses</a>
                <a href="{{ route('courses.edit', $course) }}" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 cursor-pointer">Edit Course</a>
            </div>
        </div>
    </div>
</x-layouts.app>
