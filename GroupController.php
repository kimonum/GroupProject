<?php

namespace App\Http\Controllers;

use App\Http\Requests\Group\StoreRequest;
use App\Services\GroupService;

class GroupController extends Controller
{
    public function __construct(
        private GroupService $groupService
    ) {}

    public function store(StoreRequest $request)
    {
        $group = $this->groupService->createGroup($request->validated());

        return response()->json([
            'message' => 'Группа успешно создана',
            'group' => $group
        ], 201);
    }
}