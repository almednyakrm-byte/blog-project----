<?php

use App\Models\User;
use App\Models\Post;

test('يمكن جلب مقال واحد', function () {
    $user = User::factory()->create();
    $post = Post::factory()->create(['user_id' => $user->id]);

    $response = $this->getJson("/api/posts/{$post->id}");

    $response->assertStatus(200)
        ->assertJsonPath('data.id', $post->id)
        ->assertJsonPath('data.title', $post->title);
});
