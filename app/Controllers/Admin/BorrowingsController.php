<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BorrowingModel;
use App\Models\BookModel;

class BorrowingsController extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('borrowings');
        $builder->select('borrowings.*, books.title as book_title, users.username');
        $builder->join('books', 'books.id = borrowings.book_id');
        $builder->join('users', 'users.id = borrowings.user_id');
        $builder->orderBy('borrowings.id', 'DESC');
        $data['borrowings'] = $builder->get()->getResultArray();

        return view('admin/borrowings/index', $data);
    }

    public function update($id = null)
    {
        // Handle return book
        $borrowModel = new BorrowingModel();
        $bookModel = new BookModel();

        $borrowing = $borrowModel->find($id);
        
        // Calculate fine
        $return_date = new \DateTime($borrowing['return_date']);
        $today = new \DateTime(date('Y-m-d'));
        $fine = 0;
        
        if ($today > $return_date) {
            $diff = $today->diff($return_date);
            $days = $diff->days;
            $fine = $days * 5000; // Rp 5000 per day fine
        }

        $borrowModel->update($id, [
            'status' => 'returned',
            'fine' => $fine
        ]);

        $bookModel->update($borrowing['book_id'], ['status' => 'available']);

        return redirect()->to('/admin/borrowings')->with('message', 'Book returned. Fine: Rp ' . number_format($fine, 0, ',', '.'));
    }
}
