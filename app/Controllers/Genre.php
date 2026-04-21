<?php

namespace App\Controllers;
use App\Models\GenreModel;

class Genre extends BaseController
{
    public function index()
    {
        $model = new GenreModel();
        // Mengambil data array dari model
        $data['genres'] = $model->getGenres();
        
        // Mengirim data ke view
        return view('genre_view', $data);
    }
}