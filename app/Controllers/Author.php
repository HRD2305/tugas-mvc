<?php

namespace App\Controllers;
use App\Models\AuthorModel;

class Author extends BaseController
{
    public function index()
    {
        $model = new AuthorModel();
        // Mengambil data array dari model
        $data['authors'] = $model->getAuthors();
        
        // Mengirim data ke view
        return view('author_view', $data);
    }
}