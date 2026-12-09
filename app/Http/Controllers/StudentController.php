<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    /**
     * Number of students shown on each page.
     */
    private const PER_PAGE = 5;

    /**
     * Workshop 5: only return the page. The students are loaded by JavaScript using data().
     */
    public function index()
    {
        return view('student.list');
    }

    /**
     * Workshop 5: return one page of students (optionally searched) as JSON.
     * Examples: GET /students/data?page=1
     *           GET /students/data?search=john&page=2
     */
    public function data(Request $request): JsonResponse
    {
        // Validate the query string so bad values can't break the query
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'page'   => ['nullable', 'integer', 'min:1'],
        ]);

        // 1. Get the search term
        $search = trim($validated['search'] ?? '');

        // 2. Get the requested page (default: page 1)
        $page = (int) ($validated['page'] ?? 1);

        // 3. Create a Student query
        $query = Student::query();

        // 4. Apply the search condition if a search term exists
        //    (matches name, email or phone; grouped so it can't break other conditions)
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Calculate the last page from the total number of matching students
        $total    = (clone $query)->count();
        $lastPage = max(1, (int) ceil($total / self::PER_PAGE));

        // Don't go past the last page (e.g. ?page=99)
        $page = min($page, $lastPage);

        // 5. Apply pagination using skip() and take()
        $students = $query
            ->orderBy('id')
            ->skip(($page - 1) * self::PER_PAGE)
            ->take(self::PER_PAGE)
            ->get(['id', 'name', 'email', 'phone']);

        // 6. Return the students and pagination information as JSON
        return response()->json([
            'students'     => $students,
            'current_page' => $page,
            'last_page'    => $lastPage,
            'total'        => $total,
            'per_page'     => self::PER_PAGE,
        ]);
    }

    public function create()
    {
        return view('student.create');
    }

    public function store(Request $request)
    {
        $student = Student::create($request->validate($this->rules()));

        return redirect()
            ->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    }

    public function show(Student $student)
    {
        return view('student.detail', ['student' => $student]);
    }

    public function edit(Student $student)
    {
        return view('student.edit', ['student' => $student]);
    }

    public function update(Request $request, Student $student)
    {
        $student->update($request->validate($this->rules($student)));

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }

    private function rules(?Student $student = null): array
    {
        return [
            'name'          => 'required|string|max:255',
            'email'         => [
                'required', 'email', 'max:255',
                Rule::unique('students')->ignore($student?->id),
            ],
            'phone'         => 'required|string|max:20',
            'address'       => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ];
    }
}