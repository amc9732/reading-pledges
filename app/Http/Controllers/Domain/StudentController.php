<?php

namespace App\Http\Controllers\Domain;

use App\Http\Controllers\Controller;
use App\Http\Requests\Domain\StudentRequest;
use App\Models\Pledge;
use App\Models\ReadingLog;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class StudentController extends Controller
{
    public function index(Request $request): Response
    {
        $students = $request->user()->students()
            ->withSum('readingLogs', 'minutes')
            ->with('pledges')
            ->orderBy('name')
            ->get()
            ->map(fn (Student $student) => [
                ...$this->present($student),
                'minutes' => $student->totalMinutes(),
                'owed_cents' => $student->totalOwedCents(),
            ]);

        return Inertia::render('students/Index', ['students' => $students]);
    }

    public function create(): Response
    {
        return Inertia::render('students/Create');
    }

    public function store(StudentRequest $request): RedirectResponse
    {
        $student = $request->user()->students()->create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Student added.')]);

        return to_route('students.show', $student);
    }

    public function show(Student $student): Response
    {
        Gate::authorize('view', $student);

        $student->loadSum('readingLogs', 'minutes')->load('pledges.sponsor:id,name');
        $minutes = $student->totalMinutes();

        return Inertia::render('students/Show', [
            'student' => [
                ...$this->present($student),
                'minutes' => $minutes,
                'owed_cents' => $student->totalOwedCents(),
            ],
            'pledges' => $student->pledges
                ->sortBy('sponsor.name')
                ->values()
                ->map(fn (Pledge $pledge) => [
                    'id' => $pledge->id,
                    'sponsor' => ['id' => $pledge->sponsor->id, 'name' => $pledge->sponsor->name],
                    'cents_per_minute' => $pledge->cents_per_minute,
                    'max_cents' => $pledge->max_cents,
                    'owed_cents' => $pledge->amountOwedCents($minutes),
                ]),
            'readingLogs' => $student->readingLogs()
                ->orderByDesc('read_on')
                ->orderByDesc('id')
                ->get()
                ->map(fn (ReadingLog $log) => [
                    'id' => $log->id,
                    'read_on' => $log->read_on->toDateString(),
                    'minutes' => $log->minutes,
                    'note' => $log->note,
                ]),
        ]);
    }

    public function edit(Student $student): Response
    {
        Gate::authorize('update', $student);

        return Inertia::render('students/Edit', ['student' => $this->present($student)]);
    }

    public function update(StudentRequest $request, Student $student): RedirectResponse
    {
        Gate::authorize('update', $student);

        $student->update($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Student updated.')]);

        return to_route('students.show', $student);
    }

    public function destroy(Student $student): RedirectResponse
    {
        Gate::authorize('delete', $student);

        $student->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Student deleted.')]);

        return to_route('students.index');
    }

    /**
     * @return array{id: int, name: string, grade: string|null}
     */
    private function present(Student $student): array
    {
        return [
            'id' => $student->id,
            'name' => $student->name,
            'grade' => $student->grade,
        ];
    }
}
