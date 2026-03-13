<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MainSeeder extends Seeder
{
    public function run()
    {
        // Users Data
        $users = [
            [
                'username'   => 'admin',
                'password'   => password_hash('admin', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username'   => 'user',
                'password'   => password_hash('user', PASSWORD_DEFAULT),
                'role'       => 'user',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];
        $this->db->table('users')->insertBatch($users);

        // Books Data
        $books = [
            [
                'title'       => 'Aesthetic Cloud Computing',
                'author'      => 'John Doe',
                'publisher'   => 'Tech Press',
                'year'        => 2023,
                'cover_image' => 'https://images.pexels.com/photos/17483868/pexels-photo-17483868.jpeg',
                'status'      => 'available',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'title'       => 'Minimalist Design Patterns',
                'author'      => 'Jane Smith',
                'publisher'   => 'Code Books',
                'year'        => 2022,
                'cover_image' => 'https://images.pexels.com/photos/1744445/pexels-photo-1744445.jpeg',
                'status'      => 'available',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'title'       => 'Clean Architecture',
                'author'      => 'Robert Martin',
                'publisher'   => 'Prentice Hall',
                'year'        => 2017,
                'cover_image' => 'https://images.pexels.com/photos/2228580/pexels-photo-2228580.jpeg',
                'status'      => 'available',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ]
        ];
        $this->db->table('books')->insertBatch($books);
    }
}
