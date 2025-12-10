<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Person;
use App\Models\Like;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    /**
     * Like a person
     * 
     * @OA\Post(
     *     path="/v1/like",
     *     operationId="likePerson",
     *     tags={"Likes"},
     *     summary="Like a person",
     *     description="Mark a person as liked by the user",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"person_id"},
     *             @OA\Property(property="person_id", type="integer", example=1),
     *             @OA\Property(property="session_id", type="string", example="abc123", description="Session ID for anonymous users")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successfully liked person",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Already liked or validation error",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string")
     *         )
     *     )
     * )
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function like(Request $request)
    {
        $request->validate([
            'person_id' => 'required|exists:people,id',
            'session_id' => 'nullable|string',
        ]);

        $person = Person::find($request->person_id);

        // Check if already liked
        $existingLike = Like::where('person_id', $person->id)
            ->where(function ($q) use ($request) {
                if ($request->user()) {
                    $q->where('user_id', $request->user()->id);
                } else {
                    $q->where('session_id', $request->session_id);
                }
            })
            ->first();

        if ($existingLike) {
            return response()->json([
                'success' => false,
                'message' => 'Already liked this person'
            ], 400);
        }

        Like::create([
            'person_id' => $person->id,
            'user_id' => $request->user()?->id,
            'session_id' => $request->session_id,
        ]);

        // Update like count
        $person->increment('like_count');

        return response()->json([
            'success' => true,
            'message' => 'Person liked successfully',
            'data' => [
                'person_id' => $person->id,
                'like_count' => $person->like_count,
            ]
        ]);
    }

    /**
     * Dislike a person
     * 
     * @OA\Post(
     *     path="/v1/dislike",
     *     operationId="dislikePerson",
     *     tags={"Likes"},
     *     summary="Dislike a person",
     *     description="Remove a person from the liked list",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"person_id"},
     *             @OA\Property(property="person_id", type="integer", example=1),
     *             @OA\Property(property="session_id", type="string", example="abc123")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successfully disliked person",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string")
     *         )
     *     )
     * )
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function dislike(Request $request)
    {
        $request->validate([
            'person_id' => 'required|exists:people,id',
            'session_id' => 'nullable|string',
        ]);

        $person = Person::find($request->person_id);

        Like::where('person_id', $person->id)
            ->where(function ($q) use ($request) {
                if ($request->user()) {
                    $q->where('user_id', $request->user()->id);
                } else {
                    $q->where('session_id', $request->session_id);
                }
            })
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Person disliked successfully',
        ]);
    }

    /**
     * Get list of liked people
     * 
     * @OA\Get(
     *     path="/v1/liked",
     *     operationId="getLikedPeople",
     *     tags={"Likes"},
     *     summary="Get list of liked people",
     *     description="Returns paginated list of people liked by the user",
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         description="Page number",
     *         required=false,
     *         @OA\Schema(type="integer", default=1)
     *     ),
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Items per page",
     *         required=false,
     *         @OA\Schema(type="integer", default=10)
     *     ),
     *     @OA\Parameter(
     *         name="session_id",
     *         in="query",
     *         description="Session ID for anonymous users",
     *         required=false,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successfully retrieved liked people",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="array"),
     *             @OA\Property(property="pagination", type="object")
     *         )
     *     )
     * )
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function likedList(Request $request)
    {
        $perPage = $request->query('per_page', 10);
        $page = $request->query('page', 1);
        $sessionId = $request->query('session_id');

        $query = Like::with('person.pictures');

        if ($request->user()) {
            $query->where('user_id', $request->user()->id);
        } else {
            $query->where('session_id', $sessionId);
        }

        $likes = $query->paginate($perPage, ['*'], 'page', $page);

        $people = $likes->map(function ($like) {
            return $like->person;
        });

        return response()->json([
            'success' => true,
            'data' => $people,
            'pagination' => [
                'total' => $likes->total(),
                'per_page' => $likes->perPage(),
                'current_page' => $likes->currentPage(),
                'last_page' => $likes->lastPage(),
                'from' => $likes->firstItem(),
                'to' => $likes->lastItem(),
            ]
        ]);
    }
}
