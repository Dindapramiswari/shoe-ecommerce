<?php

namespace App\Repositories;
use App\Models\Shoe;
use App\Repositories\Contracts\ShoeRepositoryInterface;

class ShoeRepository implements ShoeRepositoryInterface
{
    public function getPopularShoes($limit = 4)
    {
        return Shoe::where('is_popular', true)->take($limit)->get();
    }

    public function getAllNewShoes()
    {
        return Shoe::latest()->get();
    }

    public function find($id)
    {
        return Shoe::findOrFail($id);
    }

    public function getPrice($ticketId)
    {
        $shoe = Shoe::findOrFail($ticketId);
        return $shoe? $shoe->price: 0;
    }
    public function getAll()
{
    return Shoe::all();
}

public function getByCategory($categoryId)
{
    return Shoe::where('category_id', $categoryId)->latest()->get();
}

}