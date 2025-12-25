<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
uses(RefreshDatabase::class);

test('user cannot access tasks owned by other', function () {
    $owner = \App\Models\User::factory()->create();
    $otherUser = \App\Models\User::factory()->create();

    $ownerTask = \App\Models\Task::factory()->for($owner)->create();

    $this->actingAs($otherUser)
        ->getJson("/api/v2/tasks/{$ownerTask->id}")
        ->assertForbidden();
});

//user_cannot_update_tasks_owned_by_others
test('user cannot update tasks owned by others', function () {
    $owner = \App\Models\User::factory()->create();
    $otherUser = \App\Models\User::factory()->create();

    $ownerTask = \App\Models\Task::factory()->for($owner)->create();

    $this->actingAs($otherUser)
        ->patchJson("/api/v2/tasks/{$ownerTask->id}", [
            'name' => 'Updated Name',
        ])
        ->assertForbidden();
});

//user_cannot_delete_tasks_owned_by_others
test('user cannot delete tasks owned by others', function () {
    $owner = \App\Models\User::factory()->create();
    $otherUser = \App\Models\User::factory()->create();

    $ownerTask = \App\Models\Task::factory()->for($owner)->create();

    $this->actingAs($otherUser)
        ->deleteJson("/api/v2/tasks/{$ownerTask->id}")
        ->assertForbidden();
});

//user_cannot_complete_tasks_owned_by_others
test('user cannot complete tasks owned by others', function () {
    $owner = \App\Models\User::factory()->create([]);
    $otherUser = \App\Models\User::factory()->create();

    $ownerTask = \App\Models\Task::factory()->for($owner)->create([
        'is_completed' => false,
    ]);

    $this->actingAs($otherUser)
        ->patchJson("/api/v2/tasks/{$ownerTask->id}/complete", ['is_completed' => true])
        ->assertForbidden();
});
