<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
uses(RefreshDatabase::class);

test('user can get list of tasks', function () {
    //Arrange
    $user = \App\Models\User::factory()->create();
    $this->actingAs($user);
    \App\Models\Task::factory()->count(3)->create([ 'user_id' => $user->id ]);

    // Act
    $response = $this->getJson('/api/v2/tasks');

    // Assert
    $response->assertOk();
    $response->assertJsonCount(3, 'data');
    $response->assertJsonStructure([
        'data' => [
            ['id', 'name', 'is_completed'],
        ]
    ]);
});

test('user can get single task', function () {
    // Arrange
    $user = \App\Models\User::factory()->create();
    $this->actingAs($user);
    $task = \App\Models\Task::factory()->create([ 'user_id' => $user->id ]);

    // Act
    $response = $this->getJson('/api/v2/tasks/'.$task->id);

    // Assert
    $response->assertOk();
    $response->assertJsonStructure([
        'data' => [ 'id', 'name', 'is_completed']
    ]);
    $response->assertJson([
        'data' => [
            'id' => $task->id,
            'name' => $task->name,
            'is_completed' => $task->is_completed,
        ]
    ]);
});

test('user can create a task', function () {
    $user = \App\Models\User::factory()->create();
    $this->actingAs($user);

    $response = $this->postJson('/api/v2/tasks', [
        'name' => 'Test task',
    ]);
    $response->assertCreated();
    $response->assertJsonStructure([
        'data' => ['id', 'name', 'is_completed']
    ]);
    $this->assertDatabaseHas('tasks', [
        'name' => 'Test task',
    ]);
});

test('user cannot create invalid task', function () {
    $user = \App\Models\User::factory()->create();
    $this->actingAs($user);

    $response = $this->postJson('/api/v2/tasks', [
       'name' => '',
    ]);

    $response->assertStatus(422);
    $response->assertJsonValidationErrors('name');
});

test('user can update task', function () {
    $user = \App\Models\User::factory()->create();
    $this->actingAs($user);
    $task = \App\Models\Task::factory()->create([ 'user_id' => $user->id ]);
    $response = $this->putJson('/api/v2/tasks/'.$task->id, [
        'name' => 'Updated task',
    ]);
    $response->assertOk();
    $response->assertJsonFragment([
        'name' => 'Updated task',
    ]);
});

test('user cannot update task with invalid data', function () {
    $user = \App\Models\User::factory()->create();
    $this->actingAs($user);
    $task = \App\Models\Task::factory()->create([ 'user_id' => $user->id ]);
    $response = $this->putJson('/api/v2/tasks/'.$task->id, [
        'name' => '',
    ]);
    $response->assertStatus(422);
    $response->assertJsonValidationErrors('name');
});

test('user can toggle task completion', function () {
    $user = \App\Models\User::factory()->create();
    $this->actingAs($user);
    $task = \App\Models\Task::factory()->create([
        'is_completed' => false,
        'user_id' => $user->id,
    ]);
    $response = $this->patchJson('/api/v2/tasks/'.$task->id.'/complete', [
        'is_completed' => true,
    ]);
    $response->assertOk();
    $response->assertJsonFragment([
        'is_completed' => true,
    ]);
});

test('user cannot toggle task completion with invalid data', function () {
    $user = \App\Models\User::factory()->create();
    $this->actingAs($user);

    $task = \App\Models\Task::factory()->create([ 'user_id' => $user->id ]);
    $response = $this->patchJson('/api/v2/tasks/'.$task->id.'/complete', [
        'is_completed' => 'yes',
    ]);
    $response->assertStatus(422);
    $response->assertJsonValidationErrors('is_completed');
});

test('user can delete task', function () {
    $user = \App\Models\User::factory()->create();
    $this->actingAs($user);
    $task = \App\Models\Task::factory()->create([ 'user_id' => $user->id ]);
    $response = $this->deleteJson('/api/v2/tasks/'.$task->id);
    $response->assertNoContent();
    $this->assertDatabaseMissing('tasks', [
        'id' => $task->id,
    ]);
});
