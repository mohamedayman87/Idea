<?php

namespace App\Http\Controllers;

use App\Actions\CreateIdea;
use App\Http\Requests\StoreIdeaRequest;
use App\Http\Requests\UpdateIdeaRequest;
use App\Models\Idea;
use Gate;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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
                fn(Builder $query): Builder => $query->where('status', $status),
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
    public function create()
    {
        return view('idea.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreIdeaRequest $request)
    {
        $data = $request->safe()->except(['steps', 'image']);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('Images', 'public');
        }

        $idea = Auth::user()->ideas()->create($data);

        $steps = collect($request->steps)
            ->filter()
            ->map(fn($step) => ['description' => $step]);

        if ($steps->isNotEmpty()) {
            $idea->step()->createMany($steps);
        }

        return to_route('idea.index')->with('success', 'Idea created successfully!');
    }
    /**
     * Display the specified resource.
     */
    public function show(Idea $idea)
    {
        Gate::authorize('workwith', $idea);
        return view('idea.show', [
            'idea' => $idea,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Idea $idea)
    {
        Gate::authorize('workwith', $idea);
        return view("idea.edit", [
            'idea' => $idea
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateIdeaRequest $request, Idea $idea)
    {
        Gate::authorize('workwith', $idea);
        $data = $request->safe()->except(['steps', 'image', 'remove_image']);
        if ($request->boolean('remove_image') && $idea->image_path) {
            Storage::disk('public')->delete($idea->image_path);
            $data['image_path'] = null;
        }
        if ($request->hasFile('image')) {
            if ($idea->image_path) {
                Storage::disk('public')->delete($idea->image_path);
            }
            $data['image_path'] = $request->file('image')->store('Images', 'public');
        }
        $idea->update($data);
        $steps = collect($request->validated('steps'))
            ->filter(fn($step) => filled($step['description'] ?? null))
            ->map(fn($step) => [
                'description' => $step['description'],
                'finished' => (bool) ($step['finished'] ?? false),
            ]);
        $idea->step()->delete();
        if ($steps->isNotEmpty()) {
            $idea->step()->createMany($steps);
        }
        return to_route('idea.show', $idea)->with('success', 'Idea updated successfully!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Idea $idea)
    {
        Gate::authorize('workwith', $idea);
        $idea->delete();

        return to_route('idea.index');
    }
}
