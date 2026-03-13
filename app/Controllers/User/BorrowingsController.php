<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\BorrowingModel;
use App\Models\BookModel;

class BorrowingsController extends BaseController
{
    public function index()
    {
        $borrowModel = new \App\Models\BorrowingModel();
        
        $db = \Config\Database::connect();
        $builder = $db->table('borrowings');
        $builder->select('borrowings.*, books.title, books.cover_image');
        $builder->join('books', 'books.id = borrowings.book_id');
        $builder->where('user_id', session()->get('id'));
        $data['borrowings'] = $builder->get()->getResultArray();

        return view('user/borrowings/index', $data);
    }

    public function store()
    {
        $book_id = $this->request->getPost('book_id');
        $user_id = session()->get('id');

        $borrowModel = new BorrowingModel();
        $bookModel = new BookModel();

        // Save borrowing record
        $borrowModel->save([
            'user_id'     => $user_id,
            'book_id'     => $book_id,
            'borrow_date' => date('Y-m-d'),
            'return_date' => date('Y-m-d', strtotime('+7 days')),
            'status'      => 'borrowed'
        ]);

        // Update book status
        $bookModel->update($book_id, ['status' => 'borrowed']);

        return redirect()->to('/user/borrowings')->with('message', 'Book borrowed successfully!');
    }
}
