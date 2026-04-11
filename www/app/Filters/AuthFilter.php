<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (session()->get('user_id') !== null) {
            return;
        }

        $path = trim($request->getUri()->getPath(), '/');
        $message = 'You must be logged in to access this page.';

        if ($path === 'movies') {
            $message = 'You must be logged in to access the movies page.';
        } elseif (str_starts_with($path, 'movie/')) {
            $message = 'You must be logged in to access the movie details page.';
        }

        return redirect()->to('/sign-in')->with('error', $message);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
