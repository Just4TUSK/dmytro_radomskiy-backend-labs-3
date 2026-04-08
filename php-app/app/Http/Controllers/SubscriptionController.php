<?php

namespace App\Http\Controllers;

use App\Services\SubscriptionService;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function __construct(private SubscriptionService $service) {}

    public function index(Request $request)
    {
        return response()->json($this->service->getAll($request));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'subscriber_id' => 'required|exists:subscribers,id',
            'service'       => 'required|string',
            'topic'         => 'required|string',
            'payload'       => 'nullable|array',
            'expired_at'    => 'nullable|date_format:Y-m-d H:i:s',
        ]);

        return response()->json($this->service->create($data), 201);
    }

    public function show($id)
    {
        return response()->json($this->service->getById($id));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'service'    => 'string',
            'topic'      => 'string',
            'payload'    => 'nullable|array',
            'expired_at' => 'nullable|date_format:Y-m-d H:i:s',
        ]);

        return response()->json($this->service->update($id, $data));
    }

    public function destroy($id)
    {
        $this->service->delete($id);
        return response()->json(null, 204);
    }
}
