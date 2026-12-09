<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    // Workshop 5: Return only the student view.
    public function index()
    {
        return view('student.list');
    }

    // Workshop 5: Fetch student data, search and pagination.
    public function data(Request $request)
    {
        $search = $request->input('search', '');

        $page = max(1, (int) $request->input('page', 1));

        $perPage = 10;

        // Create student query.
        $query = Student::query();

        // Search students by name, email or phone.
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%')
                  ->orWhere('phone', 'like', '%' . $search . '%');
            });
        }

        // Get total matching records.
        $totalStudents = (clone $query)->count();

        // Calculate last page.
        $lastPage = max(1, (int) ceil($totalStudents / $perPage));

        // Prevent requesting a page beyond the last page.
        $page = min($page, $lastPage);

        // Apply pagination using take() and skip().
        $students = $query
            ->latest()
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        // Return JSON response.
        return response()->json([
            'students' => $students,
            'current_page' => $page,
            'last_page' => $lastPage,
        ]);
    }

    public function create()
    {
        return view('student.create', [
            'student' => new Student(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        Student::create($validated);

        return redirect()
            ->route('students.index')
            ->with('success', 'Student created successfully!');
    }

    public function show(Student $student)
    {
        return view('student.detail', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('student.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate(
            $this->rules($student)
        );

        $student->update($validated);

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
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students', 'email')
                    ->ignore($student?->id),
            ],

            'phone' => ['required', 'string', 'max:20'],

            'address' => ['nullable', 'string', 'max:500'],

            'date_of_birth' => [
                'nullable',
                'date',
                'before_or_equal:today'
            ],
        ];
    }
}
