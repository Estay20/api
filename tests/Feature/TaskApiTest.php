<?php

use Tests\TestCase;
use App\Models\Task;

it('can get all tasks', function () {
    Task::factory()->count(3)->create();

    $response = $this->get('/api/tasks');

    $response->assertStatus(200)
             ->assertJsonCount(3);
});