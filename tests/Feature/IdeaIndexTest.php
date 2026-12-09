<?php

use App\Models\Idea;
use App\Models\User;

it('shows all ideas when the status is absent', function (): void {
    $user = User::factory()->create();
    Idea::factory()->for($user)->create(['status' => 'pending']);
    Idea::factory()->for($user)->create(['status' => 'finished']);

    $response = $this->actingAs($user)->get('/ideas');

    $response
        ->assertOk()
        ->assertViewIs('idea.index')
        ->assertViewHas('status', null)
        ->assertViewHas('ideas', fn ($ideas) => $ideas->count() === 2);
});

it('treats an explicitly empty status as no filter', function (): void {
    $user = User::factory()->create();
    Idea::factory()->for($user)->create(['status' => 'pending']);
    Idea::factory()->for($user)->create(['status' => 'finished']);

    $response = $this->actingAs($user)->get('/ideas?status=');

    $response
        ->assertOk()
        ->assertViewHas('status', null)
        ->assertViewHas('ideas', fn ($ideas) => $ideas->count() === 2)
        ->assertSee('2 ideas')
        ->assertDontSee('marked');
});

it('filters ideas and exposes the validated status', function (string $status): void {
    $user = User::factory()->create();
    Idea::factory()->for($user)->create(['status' => $status]);
    Idea::factory()->for($user)->create([
        'status' => $status === 'pending' ? 'finished' : 'pending',
    ]);

    $response = $this->actingAs($user)->get('/ideas?'.http_build_query(['status' => $status]));

    $response
        ->assertOk()
        ->assertViewHas('status', $status)
        ->assertViewHas('ideas', fn ($ideas) => $ideas->count() === 1
            && $ideas->first()->status->value === $status);
})->with([
    'pending' => 'pending',
    'in progress' => 'in_progress',
    'finished' => 'finished',
]);

it('rejects unsupported status values', function (mixed $status): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/ideas?'.http_build_query(['status' => $status]));

    $response
        ->assertRedirect()
        ->assertSessionHasErrors('status');
})->with([
    'unsupported string' => 'unknown',
    'array' => [['pending']],
]);
