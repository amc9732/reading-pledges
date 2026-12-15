<?php

namespace App\Http\Controllers\Domain;

use App\Http\Controllers\Controller;
use App\Http\Requests\Domain\SponsorRequest;
use App\Models\Pledge;
use App\Models\Sponsor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class SponsorController extends Controller
{
    public function index(Request $request): Response
    {
        $sponsors = $request->user()->sponsors()
            ->with(['pledges.student' => fn ($query) => $query->withSum('readingLogs', 'minutes')])
            ->orderBy('name')
            ->get()
            ->map(fn (Sponsor $sponsor) => [
                ...$this->present($sponsor),
                'pledges_count' => $sponsor->pledges->count(),
                'owed_cents' => $sponsor->totalOwedCents(),
            ]);

        return Inertia::render('sponsors/Index', ['sponsors' => $sponsors]);
    }

    public function create(): Response
    {
        return Inertia::render('sponsors/Create');
    }

    public function store(SponsorRequest $request): RedirectResponse
    {
        $sponsor = $request->user()->sponsors()->create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Sponsor added.')]);

        return to_route('sponsors.show', $sponsor);
    }

    public function show(Sponsor $sponsor): Response
    {
        Gate::authorize('view', $sponsor);

        $sponsor->load(['pledges.student' => fn ($query) => $query->withSum('readingLogs', 'minutes')]);

        return Inertia::render('sponsors/Show', [
            'sponsor' => [
                ...$this->present($sponsor),
                'owed_cents' => $sponsor->totalOwedCents(),
            ],
            'pledges' => $sponsor->pledges
                ->sortBy('student.name')
                ->values()
                ->map(fn (Pledge $pledge) => [
                    'id' => $pledge->id,
                    'student' => ['id' => $pledge->student->id, 'name' => $pledge->student->name],
                    'cents_per_minute' => $pledge->cents_per_minute,
                    'max_cents' => $pledge->max_cents,
                    'minutes' => $pledge->student->totalMinutes(),
                    'owed_cents' => $pledge->owedCents(),
                ]),
        ]);
    }

    public function edit(Sponsor $sponsor): Response
    {
        Gate::authorize('update', $sponsor);

        return Inertia::render('sponsors/Edit', ['sponsor' => $this->present($sponsor)]);
    }

    public function update(SponsorRequest $request, Sponsor $sponsor): RedirectResponse
    {
        Gate::authorize('update', $sponsor);

        $sponsor->update($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Sponsor updated.')]);

        return to_route('sponsors.show', $sponsor);
    }

    public function destroy(Sponsor $sponsor): RedirectResponse
    {
        Gate::authorize('delete', $sponsor);

        $sponsor->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Sponsor deleted.')]);

        return to_route('sponsors.index');
    }

    /**
     * @return array{id: int, name: string, email: string|null, phone: string|null}
     */
    private function present(Sponsor $sponsor): array
    {
        return [
            'id' => $sponsor->id,
            'name' => $sponsor->name,
            'email' => $sponsor->email,
            'phone' => $sponsor->phone,
        ];
    }
}
