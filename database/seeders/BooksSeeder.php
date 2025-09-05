<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use Illuminate\Support\Str;

class BooksSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = [
            [
                'title' => 'Don Quijote de la Mancha',
                'author' => 'Miguel de Cervantes',
                'description' => 'Novela clásica de la literatura española. Edición en PDF de muestra.',
                'isbn' => '9788491042432',
                'pdf_path' => 'pdfs/don-quijote.pdf',
                'cover_path' => 'https://picsum.photos/seed/donq/400/600',
                'times_read' => rand(5, 200),
                'times_searched' => rand(0, 100),
                'category' => 'Clásicos',
            ],
            [
                'title' => 'Cien Años de Soledad',
                'author' => 'Gabriel García Márquez',
                'description' => 'Realismo mágico y la saga de la familia Buendía.',
                'isbn' => '9780307474728',
                'pdf_path' => 'pdfs/cien-anos.pdf',
                'cover_path' => 'https://picsum.photos/seed/cienanos/400/600',
                'times_read' => rand(10, 300),
                'times_searched' => rand(0, 120),
                'category' => 'Narrativa',
            ],
            [
                'title' => 'La Sombra del Viento',
                'author' => 'Carlos Ruiz Zafón',
                'description' => 'Misterio, libros perdidos y la Barcelona de los años 40.',
                'isbn' => '9788401339284',
                'pdf_path' => 'pdfs/sombra-del-viento.pdf',
                'cover_path' => 'https://picsum.photos/seed/sombra/400/600',
                'times_read' => rand(2, 150),
                'times_searched' => rand(0, 90),
                'category' => 'Misterio',
            ],
            [
                'title' => 'El Principito',
                'author' => 'Antoine de Saint-Exupéry',
                'description' => 'Un pequeño libro con grandes enseñanzas, ideal para todas las edades.',
                'isbn' => '9780156012195',
                'pdf_path' => 'pdfs/principito.pdf',
                'cover_path' => 'https://picsum.photos/seed/principito/400/600',
                'times_read' => rand(20, 400),
                'times_searched' => rand(5, 200),
                'category' => 'Infantil',
            ],
            [
                'title' => '1984',
                'author' => 'George Orwell',
                'description' => 'Distopía clásica sobre un estado totalitario y vigilancia.',
                'isbn' => '9780451524935',
                'pdf_path' => 'pdfs/1984.pdf',
                'cover_path' => 'https://picsum.photos/seed/1984/400/600',
                'times_read' => rand(10, 250),
                'times_searched' => rand(0, 150),
                'category' => 'Ciencia Ficción',
            ],
            [
                'title' => 'Sapiens: De animales a dioses',
                'author' => 'Yuval Noah Harari',
                'description' => 'Resumen de la historia de la humanidad en formato accesible.',
                'isbn' => '9780062316110',
                'pdf_path' => 'pdfs/sapiens.pdf',
                'cover_path' => 'https://picsum.photos/seed/sapiens/400/600',
                'times_read' => rand(5, 180),
                'times_searched' => rand(0, 120),
                'category' => 'Divulgación',
            ],
            [
                'title' => 'Introducción a la Programación en PHP',
                'author' => 'Autor Ejemplo',
                'description' => 'Guía práctica para aprender PHP y Laravel (ejemplo de PDF).',
                'isbn' => '9780000000001',
                'pdf_path' => 'pdfs/php-intro.pdf',
                'cover_path' => 'https://picsum.photos/seed/php/400/600',
                'times_read' => rand(0, 100),
                'times_searched' => rand(0, 80),
                'category' => 'Informática',
            ],
        ];

        foreach ($books as $b) {
            // Use ISBN as unique key where available
            Book::updateOrCreate([
                'isbn' => $b['isbn']
            ], array_merge($b, ['created_at' => now(), 'updated_at' => now()]));
        }
    }
}
