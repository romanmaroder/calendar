<?php

namespace App\Services;

use App\Models\Discount;
use App\Repositories\Contracts\DiscountRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class DiscountService
{
    public function __construct(
        private DiscountRepositoryInterface $discountRepo
    ) {}

    public function list(): Collection
    {
        return $this->discountRepo->all();
    }

    public function find(int $id): Discount
    {
        return $this->discountRepo->find($id);
    }

    public function create(array $data): Discount
    {
        return $this->discountRepo->create($data);
    }

    public function update(int $id, array $data): Discount
    {
        return $this->discountRepo->update($id, $data);
    }

    public function delete(int $id): void
    {
        $this->discountRepo->delete($id);
    }
}
