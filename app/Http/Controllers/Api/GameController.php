<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\GameResource;
use App\Models\Game;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index(Request $request)
    {
        $perPage = min($request->integer('per_page', 10), 50);

        $games = Game::query()->latest()->paginate($perPage);

        return GameResource::collection($games);
    }

    public function show(Game $game): GameResource
    {
        return new GameResource($game);
    }
}
