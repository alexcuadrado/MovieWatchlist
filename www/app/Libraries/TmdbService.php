<?php

namespace App\Libraries;

use CodeIgniter\HTTP\CURLRequest;
use Config\Services;
use RuntimeException;

class TmdbService
{
    private const API_BASE = 'https://api.themoviedb.org';
    private const IMAGE_BASE = 'https://image.tmdb.org/t/p/w500';

    private string $token;

    private CURLRequest $client;

    public function __construct()
    {
        $this->token = (string) (env('tmdb.apiToken') ?? env('TMDB_API_TOKEN') ?? '');

        $this->client = Services::curlrequest([
            'baseURI' => self::API_BASE,
            'headers' => [
                'accept' => 'application/json',
            ],
            'http_errors' => false,
            'timeout' => 15,
        ]);
    }

    public function searchMovies(string $query): array
    {
        $query = trim($query);

        if ($query === '') {
            return [];
        }

        $response = $this->request('search/movie', [
            'query' => $query,
            'language' => 'en-US',
            'include_adult' => 'false',
            'page' => 1,
        ]);

        $results = $response['results'] ?? [];

        return array_map(function (array $movie): array {
            return [
                'api_id' => (string) $movie['id'],
                'title' => (string) ($movie['title'] ?? ''),
                'year' => $this->extractYear((string) ($movie['release_date'] ?? '')),
                'poster' => $this->buildPosterUrl($movie['poster_path'] ?? null),
                'introduction' => (string) ($movie['overview'] ?? ''),
            ];
        }, $results);
    }

    public function getMovieDetails(string $apiId): array
    {
        $response = $this->request('movie/' . rawurlencode($apiId), [
            'append_to_response' => 'credits',
            'language' => 'en-US',
        ]);

        $genres = $response['genres'] ?? [];
        $cast = $response['credits']['cast'] ?? [];
        $crew = $response['credits']['crew'] ?? [];

        $director = '';

        foreach ($crew as $person) {
            if (($person['job'] ?? '') === 'Director') {
                $director = (string) ($person['name'] ?? '');
                break;
            }
        }

        $actorNames = [];

        foreach (array_slice($cast, 0, 5) as $actor) {
            $actorNames[] = (string) ($actor['name'] ?? '');
        }

        return [
            'api_id' => (string) ($response['id'] ?? $apiId),
            'title' => (string) ($response['title'] ?? ''),
            'year' => $this->extractYear((string) ($response['release_date'] ?? '')),
            'poster' => $this->buildPosterUrl($response['poster_path'] ?? null),
            'introduction' => (string) ($response['overview'] ?? ''),
            'genre' => implode(', ', array_map(static fn(array $genre): string => (string) ($genre['name'] ?? ''), $genres)),
            'plot' => (string) ($response['overview'] ?? ''),
            'director' => $director,
            'actors' => implode(', ', array_filter($actorNames)),
        ];
    }

    private function request(string $path, array $query): array
    {
        if ($this->token === '') {
            throw new RuntimeException('Missing TMDB API token. Set tmdb.apiToken in .env.');
        }

        $endpoint = '/3/' . ltrim($path, '/');

        $response = $this->client->request('GET', $endpoint, [
            'query' => $query,
            'headers' => [
                'Authorization' => 'Bearer ' . $this->token,
            ],
        ]);

        $status = $response->getStatusCode();

        if ($status >= 400) {
            throw new RuntimeException('TMDB request failed with status ' . $status . '.');
        }

        $data = json_decode($response->getBody(), true);

        if (! is_array($data)) {
            throw new RuntimeException('TMDB response is invalid.');
        }

        return $data;
    }

    private function extractYear(string $releaseDate): string
    {
        if ($releaseDate === '') {
            return '';
        }

        return substr($releaseDate, 0, 4);
    }

    private function buildPosterUrl(?string $posterPath): string
    {
        if ($posterPath === null || $posterPath === '') {
            return '';
        }

        return self::IMAGE_BASE . $posterPath;
    }
}
