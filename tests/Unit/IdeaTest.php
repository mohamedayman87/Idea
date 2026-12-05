<?php

use App\Models\Idea;
use App\Models\User;
use Illuminate\Support\Collection;

test('it belongs to a user', function () {
    $idea = Idea::factory()->create();
    expect($idea->user)->toBeInstanceOf(User::class);
});

test('it can has steps', function () {
    $idea = Idea::factory()->create();
    expect($idea->step)->toBeEmpty();
});
