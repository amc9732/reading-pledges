<?php

namespace App\Http\Controllers\Domain;

use App\Http\Controllers\Controller;
use App\Models\Pledge;
use App\Models\Student;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $students = $request->user()->students()
            ->withSum('readingLogs', 'minutes')
            ->with('pledges')
            ->get();

        return Inertia::render('Dashboard', [
            'stats' => [
                'students' => $students->count(),
                'sponsors' => $request->user()->sponsors()->count(),
                'minutes' => $students->sum(fn (Student $student) => $student->totalMinutes()),
                'cents_per_minute' => $students->sum(
                    fn (Student $student) => $student->pledges->sum(fn (Pledge $pledge) => $pledge->cents_per_minute),
                ),
                'owed_cents' => $students->sum(fn (Student $student) => $student->totalOwedCents()),
            ],
            'topReaders' => $students
                ->filter(fn (Student $student) => $student->totalMinutes() > 0)
                ->sortByDesc(fn (Student $student) => $student->totalMinutes())
                ->take(5)
                ->values()
                ->map(fn (Student $student) => [
                    'id' => $student->id,
                    'name' => $student->name,
                    'minutes' => $student->totalMinutes(),
                    'owed_cents' => $student->totalOwedCents(),
                ]),
        ]);
    }
}
