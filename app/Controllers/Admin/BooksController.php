<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookModel;

class BooksController extends BaseController
{
    public function index()
    {
        $booksModel = new BookModel();
        $data = [
            'books' => $booksModel->findAll()
        ];
        return view('admin/books/index', $data);
    }

    public function create()
    {
        return view('admin/books/create');
    }

    public function store()
    {
        $booksModel = new BookModel();
        
        $booksModel->save([
            'title'       => $this->request->getPost('title'),
            'author'      => $this->request->getPost('author'),
            'publisher'   => $this->request->getPost('publisher'),
            'year'        => $this->request->getPost('year'),
            'cover_image' => $this->request->getPost('cover_image'),
            'status'      => 'available'
        ]);

        return redirect()->to('/admin/books')->with('message', 'Book added successfully!');
    }
}
