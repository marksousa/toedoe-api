<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
uses(RefreshDatabase::class);

test('user can get list of tasks', function () {
    //Arrange
    \App\Models\Task::factory()->count(3)->create();

    // Act
    $response = $this->getJson('/api/v1/tasks');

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
    $task = \App\Models\Task::factory()->create();

    // Act
    $response = $this->getJson('/api/v1/tasks/'.$task->id);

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

test('user can create task', function () {
    $response = $this->postJson('/api/v1/tasks', [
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
    $response = $this->postJson('/api/v1/tasks', [
       'name' => '',
    ]);

    $response->assertStatus(422);
    $response->assertJsonValidationErrors('name');
});

test('user can update task', function () {
    $task = \App\Models\Task::factory()->create();
    $response = $this->putJson('/api/v1/tasks/'.$task->id, [
        'name' => 'Updated task',
    ]);
    $response->assertOk();
    $response->assertJsonFragment([
        'name' => 'Updated task',
    ]);
});

test('user cannot update task with invalid data', function () {
    $task = \App\Models\Task::factory()->create();
    $response = $this->putJson('/api/v1/tasks/'.$task->id, [
        'name' => '',
    ]);
    $response->assertStatus(422);
    $response->assertJsonValidationErrors('name');
});

test('user can toggle task completion', function () {
    $task = \App\Models\Task::factory()->create([ 'is_completed' => false ]);
    $response = $this->patchJson('/api/v1/tasks/'.$task->id.'/complete', [
        'is_completed' => true,
    ]);
    $response->assertOk();
    $response->assertJsonFragment([
        'is_completed' => true,
    ]);
});

test('user cannot toggle task completion with invalid data', function () {
    $task = \App\Models\Task::factory()->create([ 'is_completed' => false ]);
    $response = $this->patchJson('/api/v1/tasks/'.$task->id.'/complete', [
        'is_completed' => 'yes',
    ]);
    $response->assertStatus(422);
    $response->assertJsonValidationErrors('is_completed');
});

test('user can delete task', function () {
    $task = \App\Models\Task::factory()->create();
    $response = $this->deleteJson('/api/v1/tasks/'.$task->id);
    $response->assertNoContent();
    $this->assertDatabaseMissing('tasks', [
        'id' => $task->id,
    ]);
});
