<?php

namespace App\Models;

use CodeIgniter\Model;

class FavoriteModel extends Model
{
    protected $table            = 'favorites';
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

    public function isFavorite(int $userId, int $movieId): bool
    {
        return $this->where('user_id', $userId)->where('movie_id', $movieId)->first() !== null;
    }

    public function toggleFavorite(int $userId, int $movieId): bool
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

    public function listByUserWithMovies(int $userId): array
    {
        return $this
            ->select('movies.api_id, movies.title, movies.year, movies.poster, movies.introduction')
            ->join('movies', 'movies.id = favorites.movie_id')
            ->where('favorites.user_id', $userId)
            ->orderBy('favorites.created_at', 'DESC')
            ->findAll();
    }
}
