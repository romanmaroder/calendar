<?php

namespace App\Repositories\Eloquent;

use App\Models\Discount;
use App\Repositories\Contracts\DiscountRepositoryInterface;
use Carbon\Carbon;

class DiscountRepository implements DiscountRepositoryInterface
{
    public function all()
    {
        return Discount::with(['service', 'group', 'user'])->get();
    }

    public function find(int $id)
    {
        return Discount::with(['service', 'group', 'user'])->findOrFail($id);
    }

    public function create(array $data)
    {
        return Discount::create($data);
    }

    public function update(int $id, array $data)
    {
        $discount = Discount::findOrFail($id);
        $discount->update($data);

        return $discount->fresh();
    }

    public function delete(int $id): void
    {
        Discount::findOrFail($id)->delete();
    }

    /**
     * Ключевой метод для расчёта стоимости.
     *
     * Ищем скидки, которые применимы к паре «услуга + мастер».
     * Логика приоритета (от общего к частному):
     *   1. Глобальные скидки (все три поля null)
     *   2. Скидки на группу услуги
     *   3. Скидки на конкретную услугу
     *   4. Скидки на конкретного мастера (user_id)
     *   5. Скидки на услугу + мастера одновременно
     *
     * Возвращаем все найденные — сервис сам решит,
     * какую выбрать или сложить.
     */
    public function getActiveForService(
        int $serviceId,
        ?int $groupId = null,
        ?int $userId = null,
        ?Carbon $at = null
    ) {
        $query = Discount::activeAndValid($at);

        $query->where(function ($q) use ($serviceId, $groupId, $userId) {
            // 1. Глобальные скидки — все привязки null
            $q->where(function ($sub) {
                $sub->whereNull('service_id')
                    ->whereNull('group_id')
                    ->whereNull('user_id');
            });

            // 2. Скидки на группу услуги
            if ($groupId !== null) {
                $q->orWhere(function ($sub) use ($groupId) {
                    $sub->where('group_id', $groupId)
                        ->whereNull('service_id')
                        ->whereNull('user_id');
                });
            }

            // 3. Скидки на конкретную услугу (без привязки к мастеру)
            $q->orWhere(function ($sub) use ($serviceId) {
                $sub->where('service_id', $serviceId)
                    ->whereNull('user_id');
            });

            // 4. Скидки на конкретного мастера (без привязки к услуге/группе)
            if ($userId !== null) {
                $q->orWhere(function ($sub) use ($userId) {
                    $sub->where('user_id', $userId)
                        ->whereNull('service_id')
                        ->whereNull('group_id');
                });

                // 5. Скидка на услугу + мастера одновременно
                $q->orWhere(function ($sub) use ($serviceId, $userId) {
                    $sub->where('service_id', $serviceId)
                        ->where('user_id', $userId);
                });
            }
        });

        return $query->get();
    }
}
