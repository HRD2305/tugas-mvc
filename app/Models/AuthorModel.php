<?php

namespace App\Models;

class AuthorModel
{
    public function getAuthors()
    {
        return [
            ['id' => 1, 'nama' => 'J.K. Rowling', 'negara' => 'Inggris'],
            ['id' => 2, 'nama' => 'Raditya Dika', 'negara' => 'Indonesia'],
            ['id' => 3, 'nama' => 'George R.R. Martin', 'negara' => 'Amerika Serikat'],
            ['id' => 4, 'nama' => 'Tere Liye', 'negara' => 'Indonesia'],
            ['id' => 5, 'nama' => 'Agatha Christie', 'negara' => 'Inggris']
        ];
    }
}