<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\User\UserCollection;
use App\Http\Resources\User\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $users = User::with(['phone', 'roles', 'image'])->paginate(10);

        return (new UserCollection($users))
            ->response()
            ->setStatusCode(200);
    }

    public function show(string $id): JsonResponse
    {
        $user = User::with(['phone', 'roles', 'image'])->find($id);

        if (! $user) {
            return response()->json([
                'message' => 'User not found.',
            ], 404);
        }

        return (new UserResource($user))
            ->response()
            ->setStatusCode(200);
    }
}
