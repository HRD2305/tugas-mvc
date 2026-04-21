<?php

namespace App\Models;

class GenreModel
{
    public function getGenres()
    {
        return [
            ['id' => 1, 'nama_genre' => 'Fiksi Ilmiah', 'deskripsi' => 'Cerita berdasarkan sains dan teknologi masa depan.'],
            ['id' => 2, 'nama_genre' => 'Fantasi', 'deskripsi' => 'Kisah dengan elemen sihir atau dunia supernatural.'],
            ['id' => 3, 'nama_genre' => 'Misteri', 'deskripsi' => 'Fokus pada pemecahan teka-teki atau kejahatan.'],
            ['id' => 4, 'nama_genre' => 'Romantis', 'deskripsi' => 'Cerita yang berpusat pada hubungan cinta.'],
            ['id' => 5, 'nama_genre' => 'Horor', 'deskripsi' => 'Karya yang bertujuan memicu rasa takut atau ngeri.']
        ];
    }
}