<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // Carga los mismos eventos ficticios que muestra el catálogo HTML.
    public function run(): void
    {
        Event::create([
            'title' => 'Taller de Git y GitHub',
            'description' => 'Práctica guiada de commits, ramas y publicación de repositorios.',
            'starts_at' => '2026-12-12 15:00:00',
            'venue' => 'Laboratorio 2',
            'capacity' => 25,
            'status' => 'published',
        ]);

        Event::create([
            'title' => 'Charla de diseño web accesible',
            'description' => 'Buenas prácticas de HTML semántico, contraste y navegación con teclado.',
            'starts_at' => '2026-12-16 18:30:00',
            'venue' => 'Auditorio principal',
            'capacity' => 120,
            'status' => 'published',
        ]);

        Event::create([
            'title' => 'Feria de tecnología',
            'description' => 'Muestra de proyectos de Ingeniería de Sistemas con demostraciones en vivo.',
            'starts_at' => '2026-12-20 09:00:00',
            'venue' => 'Aula 203',
            'capacity' => 40,
            'status' => 'published',
        ]);
    }
}
