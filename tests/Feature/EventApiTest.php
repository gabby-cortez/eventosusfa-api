<?php

namespace Tests\Feature;

use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventApiTest extends TestCase
{
    use RefreshDatabase;

    // Datos válidos y ficticios reutilizados en las pruebas.
    private function eventoValido(): array
    {
        return [
            'title' => 'Feria de tecnología',
            'description' => 'Muestra ficticia de proyectos de sistemas.',
            'starts_at' => '2026-12-20T09:00:00Z',
            'venue' => 'Aula 203',
            'capacity' => 40,
            'status' => 'published',
        ];
    }

    // Listado

    public function test_coleccion_empieza_vacia_y_luego_lista_eventos(): void
    {
        $this->getJson('/api/events')
            ->assertOk()
            ->assertJsonPath('data', []);

        Event::create($this->eventoValido());

        $this->getJson('/api/events')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Feria de tecnología');
    }

    // Detalle

    public function test_detalle_devuelve_evento_y_id_inexistente_da_404(): void
    {
        $evento = Event::create($this->eventoValido());

        $this->getJson('/api/events/'.$evento->id)
            ->assertOk()
            ->assertJsonPath('data.venue', 'Aula 203');

        $this->getJson('/api/events/99999')->assertNotFound();
    }

    // Creación

    public function test_creacion_valida_responde_201_y_guarda(): void
    {
        $this->postJson('/api/events', $this->eventoValido())
            ->assertCreated()
            ->assertJsonPath('data.title', 'Feria de tecnología')
            ->assertJsonPath('data.capacity', 40);

        $this->assertDatabaseHas('events', ['title' => 'Feria de tecnología']);
    }

    public function test_datos_invalidos_responden_422_y_no_guardan(): void
    {
        $this->postJson('/api/events', ['title' => 'X'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'title', 'description', 'starts_at', 'venue', 'capacity', 'status',
            ]);

        $this->assertDatabaseCount('events', 0);
    }

    // Edición

    public function test_put_actualiza_todos_los_campos_y_cambia_la_base(): void
    {
        $evento = Event::create($this->eventoValido());

        $nuevo = [
            'title' => 'Feria de innovación',
            'description' => 'Versión ampliada de la feria.',
            'starts_at' => '2026-12-21T10:00:00Z',
            'venue' => 'Auditorio principal',
            'capacity' => 120,
            'status' => 'published',
        ];

        $this->putJson('/api/events/'.$evento->id, $nuevo)
            ->assertOk()
            ->assertJsonPath('data.title', 'Feria de innovación')
            ->assertJsonPath('data.capacity', 120);

        $this->assertDatabaseHas('events', ['id' => $evento->id, 'venue' => 'Auditorio principal']);
        $this->assertDatabaseMissing('events', ['title' => 'Feria de tecnología']);
    }

    public function test_patch_cambia_solo_un_campo(): void
    {
        $evento = Event::create($this->eventoValido());

        $this->patchJson('/api/events/'.$evento->id, ['status' => 'cancelled'])
            ->assertOk()
            ->assertJsonPath('data.status', 'cancelled')
            ->assertJsonPath('data.title', 'Feria de tecnología');

        $this->assertDatabaseHas('events', [
            'id' => $evento->id,
            'status' => 'cancelled',
            'venue' => 'Aula 203',
        ]);
    }

    public function test_edicion_invalida_responde_422_y_no_cambia_la_base(): void
    {
        $evento = Event::create($this->eventoValido());

        $this->patchJson('/api/events/'.$evento->id, ['title' => 'X', 'capacity' => 0])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['title', 'capacity']);

        $this->assertDatabaseHas('events', ['id' => $evento->id, 'title' => 'Feria de tecnología', 'capacity' => 40]);
    }

    public function test_editar_id_inexistente_da_404(): void
    {
        $this->patchJson('/api/events/99999', ['status' => 'cancelled'])
            ->assertNotFound();
    }

    // Eliminación

    public function test_delete_borra_el_evento_y_responde_204(): void
    {
        $evento = Event::create($this->eventoValido());
        $this->assertDatabaseCount('events', 1);

        $this->deleteJson('/api/events/'.$evento->id)
            ->assertNoContent();

        $this->assertDatabaseCount('events', 0);
        $this->getJson('/api/events/'.$evento->id)->assertNotFound();
    }

    public function test_eliminar_id_inexistente_da_404(): void
    {
        $this->deleteJson('/api/events/99999')->assertNotFound();
    }
}
