<?php

namespace App\Services;

use App\Models\Subscriber;

class SubscriberService
{
    public function getAll($request)
    {
        return Subscriber::with('subscriptions')
            ->orderBy($request->get('sort', 'id'), $request->get('order', 'asc'))
            ->paginate(10);
    }

    public function getById($id)
    {
        return Subscriber::with('subscriptions')->findOrFail($id);
    }

    public function create(array $data)
    {
        return Subscriber::create($data);
    }

    public function update($id, array $data)
    {
        $subscriber = Subscriber::findOrFail($id);
        $subscriber->update($data);
        return $subscriber;
    }

    public function delete($id)
    {
        return Subscriber::destroy($id);
    }
}
