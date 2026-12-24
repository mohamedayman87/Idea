<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreIdeaRequest;
use App\Http\Requests\UpdateIdeaRequest;
use App\Models\Idea;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class IdeaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'status' => ['nullable', 'string', Rule::in(['pending', 'in_progress', 'finished'])],
        ]);

        $status = $validated['status'] ?? null;

        $ideas = Auth::user()
            ->ideas()
            ->when(
                $status !== null,
                fn (Builder $query): Builder => $query->where('status', $status),
            )
            ->get();

        return view('idea.index', [
            'ideas' => $ideas,
            'status' => $status,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('idea.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreIdeaRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['steps', 'image']);
        $data['links'] = $this->normalizeLinks($data['links'] ?? []);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('Images', 'public');

            if ($path === false) {
                return back()
                    ->withInput()
                    ->withErrors(['image' => 'Failed to upload image. Please try again.']);
            }

            $data['image_path'] = $path;
        }

        $steps = collect($request->validated('steps', []))
            ->filter(fn ($step): bool => filled($step))
            ->map(fn ($step): array => ['description' => $step])
            ->values();

        DB::transaction(function () use ($data, $steps): void {
            $idea = Auth::user()->ideas()->create($data);

            if ($steps->isNotEmpty()) {
                $idea->step()->createMany($steps);
            }
        });

        return to_route('idea.index')->with('success', 'Idea created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Idea $idea): View
    {
        Gate::authorize('workwith', $idea);

        return view('idea.show', [
            'idea' => $idea,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Idea $idea): View
    {
        Gate::authorize('workwith', $idea);

        return view('idea.edit', [
            'idea' => $idea,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateIdeaRequest $request, Idea $idea): RedirectResponse
    {
        Gate::authorize('workwith', $idea);

        $data = $request->safe()->except(['steps', 'image', 'remove_image']);
        $data['links'] = $this->normalizeLinks($data['links'] ?? []);

        $oldImagePath = $idea->image_path;
        $newImagePath = null;
        $shouldDeleteOldImage = false;

        if ($request->hasFile('image')) {
            $storedPath = $request->file('image')->store('Images', 'public');

            if ($storedPath === false) {
                return back()
                    ->withInput()
                    ->withErrors(['image' => 'Failed to upload image. Please try again.']);
            }

            $newImagePath = $storedPath;
            $data['image_path'] = $newImagePath;
            $shouldDeleteOldImage = filled($oldImagePath);
        } elseif ($request->boolean('remove_image') && filled($oldImagePath)) {
            $data['image_path'] = null;
            $shouldDeleteOldImage = true;
        }

        $submittedSteps = collect($request->validated('steps', []))
            ->filter(fn (array $step): bool => filled($step['description'] ?? null))
            ->values();

        DB::transaction(function () use ($idea, $data, $submittedSteps): void {
            $idea->update($data);

            $existingSteps = $idea->step()->get()->keyBy('id');
            $keptIds = [];

            foreach ($submittedSteps as $stepData) {
                $stepId = isset($stepData['id']) ? (int) $stepData['id'] : null;
                $attributes = [
                    'description' => $stepData['description'],
                    'finished' => (bool) ($stepData['finished'] ?? false),
                ];

                if ($stepId && $existingSteps->has($stepId)) {
                    $existingSteps->get($stepId)->update($attributes);
                    $keptIds[] = $stepId;
                } else {
                    $created = $idea->step()->create($attributes);
                    $keptIds[] = $created->id;
                }
            }

            if (empty($keptIds)) {
                $idea->step()->delete();
            } else {
                $idea->step()->whereNotIn('id', $keptIds)->delete();
            }
        });

        if ($shouldDeleteOldImage && $oldImagePath) {
            Storage::disk('public')->delete($oldImagePath);
        }

        return to_route('idea.show', $idea)->with('success', 'Idea updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Idea $idea): RedirectResponse
    {
        Gate::authorize('workwith', $idea);

        $imagePath = $idea->image_path;
        $idea->delete();

        if (filled($imagePath)) {
            Storage::disk('public')->delete($imagePath);
        }

        return to_route('idea.index')->with('success', 'Idea deleted successfully.');
    }

    /**
     * @param  array<int, mixed>|null  $links
     * @return array<int, string>
     */
    private function normalizeLinks(?array $links): array
    {
        return collect($links ?? [])
            ->filter(fn ($url): bool => is_string($url) && filled(trim($url)))
            ->map(fn (string $url): string => trim($url))
            ->values()
            ->all();
    }
}
