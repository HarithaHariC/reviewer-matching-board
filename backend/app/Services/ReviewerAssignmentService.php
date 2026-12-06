<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;

class ReviewerAssignmentService
{
    private function getFilePath(): string
    {
        return storage_path('app/assignments.json');
    }

    public function all(): array
    {
        $filePath = $this->getFilePath();

        if (!File::exists($filePath)) {
            return [];
        }

        $assignments = json_decode(File::get($filePath), true);

        if (!is_array($assignments)) {
            throw new RuntimeException('Assignment storage contains invalid JSON.');
        }

        $latestAssignments = [];

        foreach ($assignments as $assignment) {
            if (!empty($assignment['articleId'])) {
                // The last record for an article takes priority.
                $latestAssignments[$assignment['articleId']] = $assignment;
            }
        }

        return array_values($latestAssignments);
    }

    public function save(string $articleId, string $reviewerId): array
    {
        $assignments = $this->all();

        $existingIndex = null;

        // Find an existing assignment for this article.
        foreach ($assignments as $index => $existingAssignment) {
            if (($existingAssignment['articleId'] ?? null) === $articleId) {
                if ($existingIndex === null) {
                    $existingIndex = $index;
                } else {
                    // Remove any duplicate records for this article.
                    unset($assignments[$index]);
                }
            }
        }

        $assignment = [
            'id' => $existingIndex !== null
                ? $assignments[$existingIndex]['id']
                : (string) Str::uuid(),

            'articleId' => $articleId,
            'reviewerId' => $reviewerId,
            'assignedAt' => now()->toIso8601String(),
        ];

        if ($existingIndex !== null) {
            // Update the existing assignment.
            $assignments[$existingIndex] = $assignment;
        } else {
            // Create a new assignment.
            $assignments[] = $assignment;
        }

        $assignments = array_values($assignments);

        $json = json_encode(
            $assignments,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
        );

        if ($json === false || File::put($this->getFilePath(), $json . PHP_EOL) === false) {
            throw new RuntimeException('Could not write assignment file.');
        }

        return $assignment;
    }
}
