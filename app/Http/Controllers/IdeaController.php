<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreIdeaRequest;
use App\Http\Requests\UpdateIdeaRequest;
use App\Models\Idea;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
        $data = $request->safe()->except('steps');

        $data['links'] = array_values(array_filter($data['links'] ?? []));

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('ideas', 'public');

            if (!$imagePath) {
                unset($data['image']);

                return back()
                    ->withInput()
                    ->withErrors(['image' => 'The image could not be uploaded.']);
            }

            $data['image_path'] = $imagePath;
        }
        unset($data['image']);

        $idea = Auth::user()->ideas()->create($data);
        $idea->step()->createMany(
            collect($request->steps)->map(fn($step) => ['description' => $step])
        );

        return to_route('idea.index')->with('success', 'Idea created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Idea $idea)
    {
        return view('idea.show', [
            'idea' => $idea,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Idea $idea)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateIdeaRequest $request, Idea $idea)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Idea $idea)
    {
        $idea->delete();

        return to_route('idea.index');
    }
}
