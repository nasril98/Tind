<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Person;
use Illuminate\Http\Request;

/**
 * @OA\Info(
 *    title="TindApp API",
 *    version="1.0.0",
 *    description="Tinder-like dating application API",
 *    @OA\Contact(
 *       email="admin@tindapp.com"
 *    ),
 * )
 */
class PeopleController extends Controller
{
    /**
     * Get list of recommended people with pagination
     * 
     * @OA\Get(
     *     path="/v1/people",
     *     operationId="getPeople",
     *     tags={"People"},
     *     summary="Get list of recommended people",
     *     description="Returns a paginated list of all recommended people with their pictures",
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
     *     @OA\Response(
     *         response=200,
     *         description="Successfully retrieved people list",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(
     *                     type="object",
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="name", type="string", example="Alice Johnson"),
     *                     @OA\Property(property="age", type="integer", example=25),
     *                     @OA\Property(property="location", type="string", example="New York"),
     *                     @OA\Property(property="like_count", type="integer", example=0),
     *                     @OA\Property(
     *                         property="pictures",
     *                         type="array",
     *                         @OA\Items(
     *                             type="object",
     *                             @OA\Property(property="id", type="integer"),
     *                             @OA\Property(property="person_id", type="integer"),
     *                             @OA\Property(property="image_url", type="string"),
     *                             @OA\Property(property="order", type="integer")
     *                         )
     *                     )
     *                 )
     *             ),
     *             @OA\Property(
     *                 property="pagination",
     *                 type="object",
     *                 @OA\Property(property="total", type="integer"),
     *                 @OA\Property(property="per_page", type="integer"),
     *                 @OA\Property(property="current_page", type="integer"),
     *                 @OA\Property(property="last_page", type="integer"),
     *                 @OA\Property(property="from", type="integer"),
     *                 @OA\Property(property="to", type="integer")
     *             )
     *         )
     *     )
     * )
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        $perPage = $request->query('per_page', 10);
        $page = $request->query('page', 1);

        $people = Person::with('pictures')
            ->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'success' => true,
            'data' => $people->items(),
            'pagination' => [
                'total' => $people->total(),
                'per_page' => $people->perPage(),
                'current_page' => $people->currentPage(),
                'last_page' => $people->lastPage(),
                'from' => $people->firstItem(),
                'to' => $people->lastItem(),
            ]
        ]);
    }

    /**
     * Get single person by ID
     * 
     * @OA\Get(
     *     path="/v1/people/{id}",
     *     operationId="getPersonById",
     *     tags={"People"},
     *     summary="Get a specific person",
     *     description="Returns a single person with all their pictures",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Person ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successfully retrieved person",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Person not found",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Person not found")
     *         )
     *     )
     * )
     * 
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $person = Person::with('pictures')->find($id);

        if (!$person) {
            return response()->json([
                'success' => false,
                'message' => 'Person not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $person
        ]);
    }
}
