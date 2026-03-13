<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // If not logged in, redirect to login page
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        // Check if role matches argument
        if ($arguments && !in_array(session()->get('role'), $arguments)) {
            return redirect()->to('/')->with('error', 'You don\'t have access to that area.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}
