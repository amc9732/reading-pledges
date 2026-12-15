<?php

namespace App\Http\Controllers\Domain;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProgressController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $students = $request->user()->students()
            ->withTotals()
            ->get()
            ->sortBy([
                fn (Student $a, Student $b) => $b->totalMinutes() <=> $a->totalMinutes(),
                fn (Student $a, Student $b) => $a->name <=> $b->name,
            ])
            ->values();

        // Students with the same minutes share a rank (1, 1, 3, ...).
        $rows = [];
        foreach ($students as $i => $student) {
            $minutes = $student->totalMinutes();
            $previous = $rows[$i - 1] ?? null;

            $rows[] = [
                'rank' => $previous !== null && $previous['minutes'] === $minutes ? $previous['rank'] : $i + 1,
                'id' => $student->id,
                'name' => $student->name,
                'grade' => $student->grade,
                'minutes' => $minutes,
                'raised_cents' => $student->totalOwedCents(),
            ];
        }

        return Inertia::render('Progress', [
            'students' => $rows,
            'totals' => [
                'minutes' => array_sum(array_column($rows, 'minutes')),
                'raised_cents' => array_sum(array_column($rows, 'raised_cents')),
            ],
        ]);
    }
}
