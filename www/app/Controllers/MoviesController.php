<?php

namespace App\Controllers;

use App\Libraries\TmdbService;
use App\Models\CommentModel;
use App\Models\FavoriteModel;
use App\Models\MovieModel;
use App\Models\SharedMovieModel;
use RuntimeException;

class MoviesController extends BaseController
{
    public function index(): string
    {
        $query = trim((string) $this->request->getGet('q'));
        $movies = [];

        if ($query !== '') {
            try {
                $movies = (new TmdbService())->searchMovies($query);
            } catch (RuntimeException $e) {
                session()->setFlashdata('error', $e->getMessage());
            }
        }

        return view('movies/index', [
            'query' => $query,
            'movies' => $movies,
        ]);
    }

    public function details(string $apiId)
    {
        $movieModel = new MovieModel();
        $favoriteModel = new FavoriteModel();
        $sharedMovieModel = new SharedMovieModel();
        $commentModel = new CommentModel();

        try {
            $apiMovie = (new TmdbService())->getMovieDetails($apiId);
            $storedMovie = $movieModel->storeFromApi($apiMovie);
        } catch (RuntimeException $e) {
            $storedMovie = $movieModel->findByApiId($apiId);

            if ($storedMovie === null) {
                return redirect()->to('/movies')->with('error', $e->getMessage());
            }

            $apiMovie = [
                'api_id' => $storedMovie['api_id'],
                'title' => $storedMovie['title'],
                'year' => $storedMovie['year'],
                'poster' => $storedMovie['poster'],
                'introduction' => $storedMovie['introduction'],
                'genre' => '',
                'plot' => $storedMovie['introduction'],
                'director' => '',
                'actors' => '',
            ];

            session()->setFlashdata('error', $e->getMessage());
        }

        $userId = (int) session()->get('user_id');
        $movieId = (int) $storedMovie['id'];

        $comments = $commentModel->listByMovie($movieId);
        $comments = array_map(function (array $comment): array {
            $comment['username'] = $this->extractUsername((string) $comment['email']);

            return $comment;
        }, $comments);

        return view('movies/details', [
            'movie' => $apiMovie,
            'isFavorite' => $favoriteModel->isFavorite($userId, $movieId),
            'isShared' => $sharedMovieModel->isSharedByUser($userId, $movieId),
            'comments' => $comments,
            'errors' => session('errors') ?? [],
        ]);
    }

    public function addComment(string $apiId)
    {
        $rules = [
            'comment' => 'required|min_length[2]|max_length[1500]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('/movie/' . rawurlencode($apiId))
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $movie = $this->ensureStoredMovie($apiId);

        if ($movie === null) {
            return redirect()->to('/movies')->with('error', 'Movie was not found.');
        }

        $commentModel = new CommentModel();
        $commentModel->insert([
            'user_id' => (int) session()->get('user_id'),
            'movie_id' => (int) $movie['id'],
            'comment' => (string) $this->request->getPost('comment'),
        ]);

        return redirect()->to('/movie/' . rawurlencode($apiId))->with('success', 'Comment added successfully.');
    }

    public function toggleFavorite()
    {
        $apiId = (string) $this->request->getPost('api_id');

        if ($apiId === '') {
            return redirect()->to('/movies')->with('error', 'Missing movie identifier.');
        }

        $movie = $this->ensureStoredMovie($apiId);

        if ($movie === null) {
            return redirect()->to('/movies')->with('error', 'Movie was not found.');
        }

        $favoriteModel = new FavoriteModel();
        $isNowFavorite = $favoriteModel->toggleFavorite((int) session()->get('user_id'), (int) $movie['id']);

        $redirectTo = (string) ($this->request->getPost('redirect_to') ?: '/movie/' . rawurlencode($apiId));
        $message = $isNowFavorite ? 'Movie added to favorites.' : 'Movie removed from favorites.';

        return redirect()->to($redirectTo)->with('success', $message);
    }

    public function toggleShared()
    {
        $apiId = (string) $this->request->getPost('api_id');

        if ($apiId === '') {
            return redirect()->to('/movies')->with('error', 'Missing movie identifier.');
        }

        $movie = $this->ensureStoredMovie($apiId);

        if ($movie === null) {
            return redirect()->to('/movies')->with('error', 'Movie was not found.');
        }

        $sharedMovieModel = new SharedMovieModel();
        $isNowShared = $sharedMovieModel->toggleShared((int) session()->get('user_id'), (int) $movie['id']);

        $redirectTo = (string) ($this->request->getPost('redirect_to') ?: '/movie/' . rawurlencode($apiId));
        $message = $isNowShared ? 'Movie shared successfully.' : 'Movie removed from shared list.';

        return redirect()->to($redirectTo)->with('success', $message);
    }

    public function favorites(): string
    {
        $movies = (new FavoriteModel())->listByUserWithMovies((int) session()->get('user_id'));

        return view('movies/favorites', [
            'movies' => $movies,
        ]);
    }

    public function shared(): string
    {
        $movies = (new SharedMovieModel())->listSharedWithMovieAndUser();
        $movies = array_map(function (array $movie): array {
            $movie['shared_by'] = $this->extractUsername((string) $movie['email']);

            return $movie;
        }, $movies);

        return view('movies/shared', [
            'movies' => $movies,
        ]);
    }

    private function ensureStoredMovie(string $apiId): ?array
    {
        $movieModel = new MovieModel();
        $movie = $movieModel->findByApiId($apiId);

        if ($movie !== null) {
            return $movie;
        }

        try {
            $apiMovie = (new TmdbService())->getMovieDetails($apiId);

            return $movieModel->storeFromApi($apiMovie);
        } catch (RuntimeException) {
            return null;
        }
    }

    private function extractUsername(string $email): string
    {
        $parts = explode('@', $email);

        return $parts[0] ?? $email;
    }
}
