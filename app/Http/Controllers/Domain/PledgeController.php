<?php

namespace App\Http\Controllers\Domain;

use App\Http\Controllers\Controller;
use App\Http\Requests\Domain\PledgeRequest;
use App\Models\Pledge;
use App\Models\Sponsor;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class PledgeController extends Controller
{
    public function create(Request $request): Response
    {
        return Inertia::render('pledges/Create', [
            ...$this->options($request->user()),
            'defaults' => [
                'student_id' => $request->integer('student') ?: null,
                'sponsor_id' => $request->integer('sponsor') ?: null,
            ],
        ]);
    }

    public function store(PledgeRequest $request): RedirectResponse
    {
        $pledge = Pledge::create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Pledge added.')]);

        return to_route('students.show', $pledge->student_id);
    }

    public function edit(Request $request, Pledge $pledge): Response
    {
        Gate::authorize('update', $pledge);

        return Inertia::render('pledges/Edit', [
            ...$this->options($request->user()),
            'pledge' => [
                'id' => $pledge->id,
                'student_id' => $pledge->student_id,
                'sponsor_id' => $pledge->sponsor_id,
                'cents_per_minute' => $pledge->cents_per_minute,
                'max_cents' => $pledge->max_cents,
            ],
        ]);
    }

    public function update(PledgeRequest $request, Pledge $pledge): RedirectResponse
    {
        Gate::authorize('update', $pledge);

        $pledge->update($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Pledge updated.')]);

        return to_route('students.show', $pledge->student_id);
    }

    public function destroy(Pledge $pledge): RedirectResponse
    {
        Gate::authorize('delete', $pledge);

        $pledge->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Pledge deleted.')]);

        return to_route('students.show', $pledge->student_id);
    }

    /**
     * The user's students and sponsors for the pledge form's dropdowns.
     *
     * @return array{students: array<int, array{id: int, name: string}>, sponsors: array<int, array{id: int, name: string}>}
     */
    private function options(User $user): array
    {
        return [
            'students' => $user->students()->orderBy('name')->get(['id', 'name'])
                ->map(fn (Student $s) => ['id' => $s->id, 'name' => $s->name])->all(),
            'sponsors' => $user->sponsors()->orderBy('name')->get(['id', 'name'])
                ->map(fn (Sponsor $s) => ['id' => $s->id, 'name' => $s->name])->all(),
        ];
    }
}
