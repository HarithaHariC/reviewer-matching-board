<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\MockAcademicData;
use Illuminate\Http\JsonResponse;

class ReviewerController extends Controller
{
    public function index(MockAcademicData $academicData): JsonResponse
    {
        return response()->json([
            'data' => $academicData->getReviewers(),
        ]);
    }
}
