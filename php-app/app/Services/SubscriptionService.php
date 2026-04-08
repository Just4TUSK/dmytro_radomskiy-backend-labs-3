<?php

namespace App\Services;

use App\Models\Subscription;

class SubscriptionService
{
    public function getAll($request)
    {
        return Subscription::orderBy(
            $request->get('sort', 'id'),
            $request->get('order', 'asc')
        )->paginate(10);
    }

    public function getById($id)
    {
        return Subscription::findOrFail($id);
    }

    public function create(array $data)
    {
        return Subscription::create($data);
    }

    public function update($id, array $data)
    {
        $sub = Subscription::findOrFail($id);
        $sub->update($data);
        return $sub;
    }

    public function delete($id)
    {
        return Subscription::destroy($id);
    }
}
