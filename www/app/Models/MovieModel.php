<?php

namespace App\Models;

use CodeIgniter\Model;

class MovieModel extends Model
{
    protected $table            = 'movies';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['api_id', 'title', 'year', 'poster', 'introduction'];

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

    public function findByApiId(string $apiId): ?array
    {
        $movie = $this->where('api_id', $apiId)->first();

        return $movie ?: null;
    }

    public function storeFromApi(array $movieData): array
    {
        $existing = $this->findByApiId((string) $movieData['api_id']);

        $payload = [
            'api_id' => (string) $movieData['api_id'],
            'title' => (string) ($movieData['title'] ?? ''),
            'year' => (string) ($movieData['year'] ?? ''),
            'poster' => (string) ($movieData['poster'] ?? ''),
            'introduction' => (string) ($movieData['introduction'] ?? ''),
        ];

        if ($existing !== null) {
            $this->update($existing['id'], $payload);

            return $this->find($existing['id']);
        }

        $newId = $this->insert($payload, true);

        return $this->find($newId);
    }
}
