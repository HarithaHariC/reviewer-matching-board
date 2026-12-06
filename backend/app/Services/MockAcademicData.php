<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use RuntimeException;

class MockAcademicData
{
    private function getJsonData(): array
    {
        $filePath = storage_path('app/mock_openalex_data.json');

        if (!File::exists($filePath)) {
            throw new RuntimeException('Mock data file not found.');
        }

        $data = json_decode(File::get($filePath), true);

        if (!is_array($data)) {
            throw new RuntimeException('Mock data JSON is invalid.');
        }

        return $data;
    }

    public function getArticles(): array
    {
        $articles = $this->getJsonData()['articles'] ?? [];

        if (!is_array($articles)) {
            return [];
        }

        $result = [];

        foreach ($articles as $article) {
            if (!is_array($article)) {
                continue;
            }

            $author = is_array($article['author'] ?? null)
                ? $article['author']
                : [];

            $id = (string) ($article['id'] ?? '');

            if ($id === '') {
                continue;
            }

            $result[] = [
                'id' => $id,
                'title' => (string) ($article['title'] ?? 'Untitled article'),
                'authorName' => (string) ($author['name'] ?? 'Unknown author'),
                'authorUniversity' => (string) ($author['institution'] ?? ''),
            ];
        }

        return $result;
    }

    public function getReviewers(): array
    {
        $reviewers = $this->getJsonData()['reviewers'] ?? [];

        if (!is_array($reviewers)) {
            return [];
        }

        $result = [];

        foreach ($reviewers as $reviewer) {
            if (!is_array($reviewer)) {
                continue;
            }

            $id = (string) ($reviewer['id'] ?? '');

            if ($id === '') {
                continue;
            }

            $result[] = [
                'id' => $id,
                'name' => (string) ($reviewer['name'] ?? 'Unknown reviewer'),
                'university' => (string) ($reviewer['institution'] ?? ''),
                'keywords' => is_array($reviewer['keywords'] ?? null)
                    ? $reviewer['keywords']
                    : [],
            ];
        }

        return $result;
    }

    public function findArticle(string $id): ?array
    {
        foreach ($this->getArticles() as $article) {
            if ($article['id'] === $id) {
                return $article;
            }
        }

        return null;
    }

    public function findReviewer(string $id): ?array
    {
        foreach ($this->getReviewers() as $reviewer) {
            if ($reviewer['id'] === $id) {
                return $reviewer;
            }
        }

        return null;
    }

    public function hasConflict(string $authorUniversity, string $reviewerUniversity): bool
    {
        $author = mb_strtolower(trim($authorUniversity));
        $reviewer = mb_strtolower(trim($reviewerUniversity));

        // If either value is missing, there is not enough information to claim a match.
        return $author !== '' && $reviewer !== '' && $author === $reviewer;
    }
}
