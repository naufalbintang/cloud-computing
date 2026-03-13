<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\BookModel;

class BooksController extends BaseController
{
    public function index()
    {
        $booksModel = new BookModel();
        $data = [
            'books' => $booksModel->where('status', 'available')->findAll()
        ];
        return view('user/books/index', $data);
    }
}
