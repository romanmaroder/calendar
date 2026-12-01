<?php

namespace App\Repositories\Contracts;

use Carbon\Carbon;

interface DiscountRepositoryInterface
{
    public function all();

    public function find(int $id);

    public function create(array $data);

    public function update(int $id, array $data);

    public function delete(int $id);

    /**
     * Возвращает все активные скидки, применимые к конкретной услуге
     * для конкретного мастера. Учитывает:
     * - глобальные скидки (service_id, group_id, user_id = null)
     * - скидки на группу услуги
     * - скидки на конкретную услугу
     * - скидки на конкретного мастера
     * - скидки на услугу + мастера одновременно
     */
    public function getActiveForService(
        int $serviceId,
        ?int $groupId = null,
        ?int $userId = null,
        ?Carbon $at = null
    );
}
