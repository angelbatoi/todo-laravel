<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_pagina_principal_es_mostra(): void
    {
        Task::factory()->create(['title' => 'Preparar el servidor']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Preparar el servidor');
    }

    public function test_es_pot_crear_una_tasca(): void
    {
        $this->post('/tasks', ['title' => 'Configurar Deployer'])
            ->assertRedirect('/');

        $this->assertDatabaseHas('tasks', ['title' => 'Configurar Deployer', 'done' => false]);
    }

    public function test_el_titol_es_obligatori(): void
    {
        $this->post('/tasks', ['title' => ''])
            ->assertSessionHasErrors('title');

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_es_pot_marcar_i_desmarcar_una_tasca(): void
    {
        $task = Task::factory()->create(['done' => false]);

        $this->patch("/tasks/{$task->id}/toggle")->assertRedirect('/');
        $this->assertTrue($task->fresh()->done);

        $this->patch("/tasks/{$task->id}/toggle");
        $this->assertFalse($task->fresh()->done);
    }

    public function test_es_pot_eliminar_una_tasca(): void
    {
        $task = Task::factory()->create();

        $this->delete("/tasks/{$task->id}")->assertRedirect('/');

        $this->assertModelMissing($task);
    }
}
