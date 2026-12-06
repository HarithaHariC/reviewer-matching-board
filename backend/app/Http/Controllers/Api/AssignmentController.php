<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AssignReviewerRequest;
use App\Services\MockAcademicData;
use App\Services\ReviewerAssignmentService;
use Illuminate\Http\JsonResponse;
use RuntimeException;

class AssignmentController extends Controller
{
    public function index(
        ReviewerAssignmentService $assignmentService
    ): JsonResponse {
        return response()->json([
            'data' => $assignmentService->all(),
        ]);
    }

    public function store(
        AssignReviewerRequest $request,
        MockAcademicData $academicData,
        ReviewerAssignmentService $assignmentService
    ): JsonResponse {
        $article = $academicData->findArticle($request->input('articleId'));

        if (!$article) {
            return response()->json([
                'message' => 'Article not found.',
            ], 404);
        }

        $reviewer = $academicData->findReviewer($request->input('reviewerId'));

        if (!$reviewer) {
            return response()->json([
                'message' => 'Reviewer not found.',
            ], 404);
        }

        // Always validate the conflict on the backend.
        if ($academicData->hasConflict(
            $article['authorUniversity'],
            $reviewer['university']
        )) {
            return response()->json([
                'message' => 'Conflict of Interest: the reviewer and article author belong to the same university.',
            ], 409);
        }

        try {
            $assignment = $assignmentService->save(
                $article['id'],
                $reviewer['id']
            );
        } catch (RuntimeException $exception) {
            report($exception);

            return response()->json([
                'message' => 'Unable to save the assignment.',
            ], 500);
        }

        return response()->json([
            'message' => 'Reviewer assigned successfully.',
            'data' => $assignment,
        ], 200);
    }
}
