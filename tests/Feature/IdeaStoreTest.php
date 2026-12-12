<?php

use App\Models\User;
use Illuminate\Contracts\Filesystem\Factory as FilesystemFactory;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\UploadedFile;
use Mockery;

it('returns to the form without creating an idea when the image upload fails', function (): void {
    $disk = Mockery::mock(FilesystemAdapter::class);
    $disk->shouldReceive('putFileAs')->once()->andReturn(false);

    $factory = Mockery::mock(FilesystemFactory::class);
    $factory->shouldReceive('disk')->once()->with('public')->andReturn($disk);
    $this->app->instance(FilesystemFactory::class, $factory);

    $user = User::factory()->create();

    $response = $this
        ->from('/ideas/create')
        ->actingAs($user)
        ->post('/ideas', [
            'title' => 'A new idea',
            'description' => 'A description',
            'status' => 'pending',
            'links' => [],
            'image' => UploadedFile::fake()->createWithContent(
                'idea.jpg',
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='),
            ),
        ]);

    $response
        ->assertRedirect('/ideas/create')
        ->assertSessionHasErrors('image')
        ->assertSessionHasInput('title', 'A new idea');

    $this->assertDatabaseMissing('ideas', [
        'user_id' => $user->id,
        'title' => 'A new idea',
    ]);
});
