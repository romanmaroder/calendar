<?php

namespace App\Services;

use App\Models\Service;
use App\Repositories\Contracts\ServicePriceHistoryRepositoryInterface;
use App\Repositories\Contracts\ServiceRepositoryInterface;
use App\Repositories\Contracts\UserMasterServiceRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;

readonly class ServiceService
{
    public function __construct(
        private ServiceRepositoryInterface $serviceRepo,
        private ServicePriceHistoryRepositoryInterface $historyRepo,
        private UserMasterServiceRepositoryInterface $masterServiceRepo
    ) {
    }

    public function list(): Collection
    {
        return $this->serviceRepo->all();
    }

    public function listActive(): Collection
    {
        return $this->serviceRepo->getActiveOrdered();
    }

    public function find(int $id): Service
    {
        return $this->serviceRepo->find($id);
    }

    /**
     * Создание услуги + запись первой цены в историю.
     */

    public function create(array $data): Service
    {
        // 1. Вырезаем changed_by из данных для репозитория (массовое присваивание)
        $massData = Arr::except($data, ['changed_by']);

        // 2. Создаём услугу через репозиторий (он делает Service::create($massData))
        $service = $this->serviceRepo->create($massData);

        // 3. Фиксируем начальную цену в истории
        // Примечание: если ключ 'price' есть в $data, используем его, иначе берём из модели
        $price = $data['price'] ?? $service->price;

        $this->historyRepo->create([
                                       'service_id' => $service->id,
                                       'price'      => (float)$price,
                                       'changed_at' => now(),
                                       'changed_by' => $data['changed_by'] ?? null,
                                   ]);

        return $service;
    }

    /**
     * Обновление услуги.
     * Если цена изменилась — записываем в историю.
     */

    public function update(int $id, array $data): Service
    {
        $service = $this->serviceRepo->find($id);
        if (!$service) {
            throw new \Exception("Service not found with id: $id");
        }

        $oldPrice = (float)$service->price;
        $newPrice = isset($data['price']) ? (float)$data['price'] : $oldPrice;

        // 1. Исключаем changed_by для обновления через репозиторий
        $massData = Arr::except($data, ['changed_by']);

        // 2. Обновляем модель через репозиторий
        $updated = $this->serviceRepo->update($id, $massData);


        // 3. Записываем в историю только если цена реально изменилась
        if ($newPrice !== $oldPrice) {
            $this->historyRepo->create([
                                           'service_id' => $id,
                                           'price'      => $newPrice,
                                           'changed_at' => now(),
                                           'changed_by' => $data['changed_by'] ?? null,
                                       ]);
        }

        return $updated;
    }

    public function delete(int $id): void
    {
        $this->serviceRepo->delete($id);
    }

    public function getHistory(int $serviceId): Collection
    {
        return $this->historyRepo->getByService($serviceId);
    }

    /**
     * Возвращает все активные услуги с ценами конкретного мастера.
     *
     * Для каждой услуги показывает:
     * - base_price — цена из таблицы services
     * - has_custom_price — есть ли запись в user_master_services
     * - price_type, price_value — если запись есть
     * - master_price — итоговая цена мастера (базовая или рассчитанная)
     *
     * @param int $userId ID мастера
     * @return array Массив услуг с ценами
     */
    public function listWithMasterPricing(int $userId): array
    {
        // Запрос 1: все активные услуги с группами
        $services = $this->serviceRepo->getActiveOrdered();

        // Запрос 2: все записи мастера (одним запросом, не по услугам)
        $masterServices = $this->masterServiceRepo->getByUser($userId)
            ->keyBy('service_id');

        $result = [];

        foreach ($services as $service) {
            $basePrice = (float)$service->price;

            // Есть ли индивидуальная запись для этой услуги?
            $masterRecord = $masterServices->get($service->id);

            if ($masterRecord) {
                $priceType = $masterRecord->price_type;
                $priceValue = (float)$masterRecord->price_value;

                // Считаем итоговую цену мастера
                $masterPrice = match ($priceType) {
                    'fixed'   => $priceValue,
                    'percent' => round($basePrice * ($priceValue / 100), 2),
                    'amount'  => round($basePrice + $priceValue, 2),
                    default   => $basePrice, // 'base'
                };

                $hasCustom = $priceType !== 'base';
            } else {
                // Записи нет — мастер работает по базовой цене
                $priceType = null;
                $priceValue = null;
                $masterPrice = $basePrice;
                $hasCustom = false;
            }

            $result[] = [
                'id' => $service->id,
                'name' => $service->name,
                'group_id' => $service->group_id,
                'group_name' => $service->group?->name,
                'base_price' => $basePrice,
                'has_custom_price' => $hasCustom,
                'price_type' => $priceType,
                'price_value' => $priceValue,
                'master_price' => $masterPrice,
                'description' => $service->description,
                'is_active' => $service->is_active,
                // ID записи в user_master_services — нужно для редактирования
                // через API (PUT /user-master-services/{id})
                'master_service_id' => $masterRecord?->id,
            ];
        }

        return $result;
    }
}
