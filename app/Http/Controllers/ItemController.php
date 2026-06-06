<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Api\BaseController;
use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Models\Item;
use Illuminate\Http\JsonResponse;

class ItemController extends BaseController
{
    public function index(): JsonResponse
    {
        $items = Item::with('category')->latest()->get();

        return $this->success($items, 'Items retrieved successfully.');
    }

    public function store(StoreItemRequest $request): JsonResponse
    {
        $item = Item::create($request->validated());

        return $this->success(
            $item->load('category'),
            'Item created successfully.',
            201
        );
    }

    public function show(string $id): JsonResponse
    {
        $item = Item::with('category')->find($id);

        if (!$item) {
            return $this->error('Item not found.', [], 404);
        }

        return $this->success($item, 'Item retrieved successfully.');
    }

    public function update(UpdateItemRequest $request, string $id): JsonResponse
    {
        $item = Item::find($id);

        if (!$item) {
            return $this->error('Item not found.', [], 404);
        }

        $item->update($request->validated());

        return $this->success(
            $item->load('category'),
            'Item updated successfully.'
        );
    }

    public function destroy(string $id): JsonResponse
    {
        $item = Item::find($id);

        if (!$item) {
            return $this->error('Item not found.', [], 404);
        }

        $item->delete();

        return $this->success([], 'Item deleted successfully.');
    }
}