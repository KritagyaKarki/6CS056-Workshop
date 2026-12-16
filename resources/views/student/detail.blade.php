<x-layouts.app title="Student Details">
    <div class="mx-auto w-full max-w-3xl">
        <h1 class="mb-6 text-2xl font-bold">Student Details</h1>

        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <p class="text-sm text-slate-500">ID</p>
                    <p class="mt-1 font-medium text-slate-900">{{ $student->id }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Name</p>
                    <p class="mt-1 font-medium text-slate-900">{{ $student->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Email</p>
                    <p class="mt-1 font-medium text-slate-900">{{ $student->email }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Phone</p>
                    <p class="mt-1 font-medium text-slate-900">{{ $student->phone }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-sm text-slate-500">Address</p>
                    <p class="mt-1 font-medium text-slate-900">{{ $student->address }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Date of Birth</p>
                    <p class="mt-1 font-medium text-slate-900">{{ $student->date_of_birth?->format('d M Y') }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Age</p>
                    <p class="mt-1 font-medium text-slate-900">{{ $student->age ?? 'Not available' }}</p>
                </div>
            </div>

            <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">Back to Students</a>
                <a href="{{ route('students.edit', $student) }}" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 cursor-pointer">Edit Student</a>
            </div>
        </div>
    </div>
</x-layouts.app>
