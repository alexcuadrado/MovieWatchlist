<?php

namespace App\Models;

use CodeIgniter\Model;

class SharedMovieModel extends Model
{
    protected $table            = 'shared_movies';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['user_id', 'movie_id'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = true;
    protected $cleanValidationRules = true;

    public function isSharedByUser(int $userId, int $movieId): bool
    {
        return $this->where('user_id', $userId)->where('movie_id', $movieId)->first() !== null;
    }

    public function toggleShared(int $userId, int $movieId): bool
    {
        $existing = $this->where('user_id', $userId)->where('movie_id', $movieId)->first();

        if ($existing !== null) {
            $this->delete($existing['id']);

            return false;
        }

        $this->insert([
            'user_id' => $userId,
            'movie_id' => $movieId,
        ]);

        return true;
    }

    public function listSharedWithMovieAndUser(): array
    {
        return $this
            ->select('movies.api_id, movies.title, movies.year, movies.poster, users.email')
            ->join('movies', 'movies.id = shared_movies.movie_id')
            ->join('users', 'users.id = shared_movies.user_id')
            ->orderBy('shared_movies.created_at', 'DESC')
            ->findAll();
    }
}
