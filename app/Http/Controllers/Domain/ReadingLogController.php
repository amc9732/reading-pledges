<?php

namespace App\Http\Controllers\Domain;

use App\Http\Controllers\Controller;
use App\Http\Requests\Domain\ReadingLogRequest;
use App\Models\ReadingLog;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ReadingLogController extends Controller
{
    public function create(Request $request): Response
    {
        return Inertia::render('reading-logs/Create', [
            'students' => $this->studentOptions($request->user()),
            'defaults' => [
                'student_id' => $request->integer('student') ?: null,
                'read_on' => today()->toDateString(),
            ],
        ]);
    }

    public function store(ReadingLogRequest $request): RedirectResponse
    {
        $log = ReadingLog::create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Reading logged.')]);

        return to_route('students.show', $log->student_id);
    }

    public function edit(Request $request, ReadingLog $readingLog): Response
    {
        Gate::authorize('update', $readingLog);

        return Inertia::render('reading-logs/Edit', [
            'students' => $this->studentOptions($request->user()),
            'log' => [
                'id' => $readingLog->id,
                'student_id' => $readingLog->student_id,
                'read_on' => $readingLog->read_on->toDateString(),
                'minutes' => $readingLog->minutes,
                'note' => $readingLog->note,
            ],
        ]);
    }

    public function update(ReadingLogRequest $request, ReadingLog $readingLog): RedirectResponse
    {
        Gate::authorize('update', $readingLog);

        $readingLog->update($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Reading log updated.')]);

        return to_route('students.show', $readingLog->student_id);
    }

    public function destroy(ReadingLog $readingLog): RedirectResponse
    {
        Gate::authorize('delete', $readingLog);

        $readingLog->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Reading log deleted.')]);

        return to_route('students.show', $readingLog->student_id);
    }

    /**
     * @return array<int, array{id: int, name: string}>
     */
    private function studentOptions(User $user): array
    {
        return $user->students()->orderBy('name')->get(['id', 'name'])
            ->map(fn (Student $s) => ['id' => $s->id, 'name' => $s->name])->all();
    }
}
