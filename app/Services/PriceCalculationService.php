<?php

namespace App\Services;

use App\Models\Discount;
use App\Repositories\Contracts\DiscountRepositoryInterface;
use App\Repositories\Contracts\ServiceRepositoryInterface;
use App\Repositories\Contracts\UserMasterServiceRepositoryInterface;
use Carbon\Carbon;

readonly class PriceCalculationService
{
    public function __construct(
        private UserMasterServiceRepositoryInterface $masterServiceRepo,
        private DiscountRepositoryInterface $discountRepo,
        private ServiceRepositoryInterface $serviceRepo
    ) {
    }

    /**
     * Главная функция — рассчитать итоговую стоимость услуги
     * для конкретного мастера с учётом скидок.
     *
     * @param int      $serviceId  ID услуги
     * @param int|null $userId    ID мастера (null = базовая цена без мастер-наценки)
     * @param bool     $applyDiscounts Применять ли скидки
     * @param Carbon|null $at    Момент времени, на который считаем (по умолчанию сейчас)
     * @return array {
     *     @var float  $base_price       Базовая цена из таблицы services
     *     @var float  $master_price     Цена мастера (после применения price_type)
     *     @var float  $discount_amount  Сумма скидки
     *     @var float  $final_price       Итоговая цена
     *     @var array  $discounts_details Детализация по каждой применённой скидке
     *     @var string $price_type        Какой тип цены использован (base/fixed/percent)
     * }
     */
    public function calculate(
        int $serviceId,
        ?int $userId = null,
        bool $applyDiscounts = true,
        ?Carbon $at = null
    ): array {
        $at = $at ?? Carbon::now();

        // --- Шаг 1. Получаем услугу и её базовую цену ---
        $service = $this->serviceRepo->find($serviceId);
        $basePrice = (float) $service->price;

        // --- Шаг 2. Определяем цену мастера ---
        $masterPrice = $basePrice;
        $priceType = 'base';

        if ($userId !== null) {
            $masterService = $this->masterServiceRepo->getByUserAndService($userId, $serviceId);

            if ($masterService) {
                $priceType = $masterService->price_type;
                $priceValue = (float) $masterService->price_value;

                switch ($priceType) {
                    case 'base':
                        $masterPrice = $basePrice;
                        break;

                    case 'fixed':
                        $masterPrice = $priceValue;
                        break;

                    case 'percent':
                        $masterPrice = $basePrice * ($priceValue / 100);
                        break;

                    case 'amount':
                        // Базовая цена плюс/минус фиксированная сумма
                        // price_value = -100 → 1500 - 100 = 1400 ₽
                        // price_value = +500 → 1500 + 500 = 2000 ₽
                        $masterPrice = $basePrice + $priceValue;
                        break;
                }

            }
        }

        // Округляем до 2 знаков
        $masterPrice = round($masterPrice, 2);

        // --- Шаг 3. Применяем скидки ---
        $discountAmount = 0.0;
        $discountsDetails = [];

        if ($applyDiscounts) {
            $groupId = $service->group_id;

            $discounts = $this->discountRepo->getActiveForService(
                $serviceId,
                $groupId,
                $userId,
                $at
            );

            // Разделяем скидки на стекируемые и нестекируемые
            $stackable = $discounts->where('is_stackable', true);
            $nonStackable = $discounts->where('is_stackable', false);

            // Среди нестекируемых выбираем максимальную скидку
            $bestNonStackable = null;
            $bestNonStackableAmount = 0.0;

            foreach ($nonStackable as $discount) {
                $amount = $this->calculateDiscountAmount($discount, $masterPrice);
                if ($amount > $bestNonStackableAmount) {
                    $bestNonStackable = $discount;
                    $bestNonStackableAmount = $amount;
                }
            }

            // Если нашли лучшую нестекируемую скидку — добавляем
            if ($bestNonStackable !== null) {
                $discountAmount += $bestNonStackableAmount;
                $discountsDetails[] = $this->buildDiscountDetail($bestNonStackable, $bestNonStackableAmount);
            }

            // Добавляем все стекируемые скидки
            foreach ($stackable as $discount) {
                $amount = $this->calculateDiscountAmount($discount, $masterPrice);
                $discountAmount += $amount;
                $discountsDetails[] = $this->buildDiscountDetail($discount, $amount);
            }
        }

        // Сумма скидки не может превышать цену мастера
        $discountAmount = min($discountAmount, $masterPrice);
        $discountAmount = round($discountAmount, 2);

        $finalPrice = round($masterPrice - $discountAmount, 2);

        // Не даём уйти в минус
        if ($finalPrice < 0) {
            $finalPrice = 0.0;
        }

        return [
            'base_price'        => $basePrice,
            'master_price'      => $masterPrice,
            'discount_amount'   => $discountAmount,
            'final_price'       => $finalPrice,
            'discounts_details' => $discountsDetails,
            'price_type'        => $priceType,
        ];
    }

    /**
     * Расчёт суммы отдельной скидки.
     *
     * Учитывает:
     * - min_price: если цена мастера ниже min_price, скидка не применяется
     * - max_discount_amount: ограничение максимальной суммы скидки
     *
     * @param Discount $discount   Модель скидки
     * @param float    $masterPrice Цена мастера (до скидок)
     * @return float Сумма скидки в валюте
     */
    private function calculateDiscountAmount(Discount $discount, float $masterPrice): float
    {
        // Проверка минимальной цены
        if ($discount->min_price !== null) {
            if ($masterPrice < (float) $discount->min_price) {
                return 0.0; // Скидка не применяется — цена ниже порога
            }
        }

        $amount = 0.0;

        if ($discount->type === 'percent') {
            // Процент от цены мастера
            $amount = $masterPrice * ((float) $discount->value / 100);
        } else {
            // Фиксированная сумма скидки
            $amount = (float) $discount->value;
        }

        // Ограничение максимальной суммы скидки
        if ($discount->max_discount_amount !== null) {
            $amount = min($amount, (float) $discount->max_discount_amount);
        }

        // Скидка не может превышать цену
        $amount = min($amount, $masterPrice);

        return round($amount, 2);
    }

    /**
     * Формирует массив с детализацией скидки —
     * возвращается в ответе API для прозрачности.
     */
    private function buildDiscountDetail(Discount $discount, float $amount): array
    {
        return [
            'id'                  => $discount->id,
            'name'                => $discount->name,
            'type'                => $discount->type,
            'value'               => (float) $discount->value,
            'calculated_amount'   => $amount,
            'is_stackable'        => $discount->is_stackable,
        ];
    }
}


/// New version
///
//
//namespace App\Services;
//
//use App\Models\Discount;
//use App\Repositories\Contracts\DiscountRepositoryInterface;
//use App\Repositories\Contracts\ServiceRepositoryInterface;
//use App\Repositories\Contracts\UserMasterServiceRepositoryInterface;
//use Carbon\Carbon;
//
//readonly class PriceCalculationService
//{
//    public function __construct(
//        private UserMasterServiceRepositoryInterface $masterServiceRepo,
//        private DiscountRepositoryInterface $discountRepo,
//        private ServiceRepositoryInterface $serviceRepo,
//    ) {}
//
//    /**
//     * Рассчитать итоговую стоимость услуги для мастера с учётом скидок.
//     *
//     * Приоритет скидок (срабатывает только один уровень):
//     *   1. Ручная скидка оператора (manual_discount) — если задана, остальное игнорируем
//     *   2. Скидки из таблицы discounts — акции, правила, комбинации
//     *   3. Скидка клиента (clients.discount) — если на уровне 2 ничего не сработало
//     *
//     * @param int         $serviceId       ID услуги
//     * @param int|null    $userId          ID мастера (null = базовая цена)
//     * @param bool        $applyDiscounts   Применять ли скидки
//     * @param float|null  $manualDiscount  Ручная скидка оператора в рублях (приоритет 1)
//     * @param float|null  $clientDiscount  Скидка клиента в процентах (приоритет 3)
//     * @param Carbon|null $at              Момент времени для проверки периодов скидок
//     */
//    public function calculate(
//        int $serviceId,
//        ?int $userId = null,
//        bool $applyDiscounts = true,
//        ?float $manualDiscount = null,
//        ?float $clientDiscount = null,
//        ?Carbon $at = null,
//    ): array {
//        $at = $at ?? Carbon::now();
//
//        // ──────────────────────────────────────────────
//        // Шаг 1. Базовая цена услуги
//        // ──────────────────────────────────────────────
//        $service = $this->serviceRepo->find($serviceId);
//        $basePrice = (float) $service->price;
//
//        // ──────────────────────────────────────────────
//        // Шаг 2. Цена мастера
//        // ──────────────────────────────────────────────
//        $masterPrice = $basePrice;
//        $priceType = 'base';
//
//        if ($userId !== null) {
//            $masterService = $this->masterServiceRepo->getByUserAndService($userId, $serviceId);
//
//            if ($masterService) {
//                $priceType = $masterService->price_type;
//                $priceValue = (float) $masterService->price_value;
//
//                switch ($priceType) {
//                    case 'base':
//                        // Мастер работает по базовой цене
//                        $masterPrice = $basePrice;
//                        break;
//
//                    case 'fixed':
//                        // Мастер установил свою фиксированную цену
//                        $masterPrice = $priceValue;
//                        break;
//
//                    case 'percent':
//                        // Мастер работает с наценкой/скидкой в процентах
//                        // price_value = 110 → 1000 × 110% = 1100 ₽
//                        // price_value = 90  → 1000 × 90%  = 900 ₽
//                        $masterPrice = $basePrice * ($priceValue / 100);
//                        break;
//
//                    case 'amount':
//                        // Базовая цена ± фиксированная сумма
//                        // price_value = -100 → 1000 - 100 = 900 ₽
//                        // price_value = +500 → 1000 + 500 = 1500 ₽
//                        $masterPrice = $basePrice + $priceValue;
//                        break;
//                }
//            }
//        }
//
//        $masterPrice = round($masterPrice, 2);
//
//        // ──────────────────────────────────────────────
//        // Шаг 3. Скидки
//        // ──────────────────────────────────────────────
//        $discountAmount = 0.0;
//        $discountsDetails = [];
//
//        if ($applyDiscounts) {
//            // ── Приоритет 1: ручная скидка оператора ──
//            // Если задана — применяем и выходим, остальное игнорируем.
//            if ($manualDiscount !== null && $manualDiscount > 0) {
//                $discountAmount = min($manualDiscount, $masterPrice);
//                $discountsDetails[] = [
//                    'name'              => 'Ручная скидка оператора',
//                    'type'              => 'manual',
//                    'value'             => $manualDiscount,
//                    'calculated_amount' => $discountAmount,
//                    'is_stackable'      => false,
//                ];
//            } else {
//                // ── Приоритет 2: скидки из таблицы discounts ──
//                $discountsDetails = $this->applyTableDiscounts(
//                    $serviceId,
//                    $service->group_id ?? null,
//                    $userId,
//                    $masterPrice,
//                    $at
//                );
//
//                $discountAmount = array_sum(
//                    array_column($discountsDetails, 'calculated_amount')
//                );
//
//                // ── Приоритет 3: скидка клиента ──
//                // Только если на уровне 2 ничего не сработало.
//                if ($discountAmount === 0.0 && $clientDiscount !== null && $clientDiscount > 0) {
//                    $discountAmount = $masterPrice * ($clientDiscount / 100);
//                    $discountAmount = min($discountAmount, $masterPrice);
//
//                    $discountsDetails[] = [
//                        'name'              => 'Скидка клиента ' . $clientDiscount . '%',
//                        'type'              => 'client',
//                        'value'             => $clientDiscount,
//                        'calculated_amount' => round($discountAmount, 2),
//                        'is_stackable'      => false,
//                    ];
//                }
//            }
//        }
//
//        // Сумма скидки не может превышать цену мастера
//        $discountAmount = min($discountAmount, $masterPrice);
//        $discountAmount = round($discountAmount, 2);
//
//        $finalPrice = round($masterPrice - $discountAmount, 2);
//        $finalPrice = max($finalPrice, 0.0);
//
//        return [
//            'base_price'        => $basePrice,
//            'master_price'      => $masterPrice,
//            'discount_amount'   => $discountAmount,
//            'final_price'       => $finalPrice,
//            'discounts_details' => $discountsDetails,
//            'price_type'        => $priceType,
//        ];
//    }
//
//    /**
//     * Применяет скидки из таблицы discounts.
//     *
//     * Логика:
//     *   1. Находим все подходящие скидки
//     *   2. Фильтруем по min_price
//     *   3. Если есть нестекируемые — берём лучшую (максимальную) + все стекируемые
//     *   4. Если все стекируемые — суммируем
//     *
//     * @return array Массив детализаций скидок
//     */
//    private function applyTableDiscounts(
//        int $serviceId,
//        ?int $groupId,
//        ?int $userId,
//        float $masterPrice,
//        Carbon $at
//    ): array {
//        $discounts = $this->discountRepo->getActiveForService(
//            $serviceId,
//            $groupId,
//            $userId,
//            $at
//        );
//
//        // Фильтруем по min_price — скидки с порогом, который не достигнут, не участвуют
//        $eligible = $discounts->filter(function (Discount $d) use ($masterPrice) {
//            return $d->min_price === null || $masterPrice >= (float) $d->min_price;
//        });
//
//        if ($eligible->isEmpty()) {
//            return [];
//        }
//
//        $stackable = $eligible->where('is_stackable', true);
//        $nonStackable = $eligible->where('is_stackable', false);
//
//        $details = [];
//
//        // Среди нестекируемых — выбираем одну, самую выгодную
//        if ($nonStackable->isNotEmpty()) {
//            $best = null;
//            $bestAmount = 0.0;
//
//            foreach ($nonStackable as $discount) {
//                $amount = $this->computeDiscountAmount($discount, $masterPrice);
//                if ($amount > $bestAmount) {
//                    $best = $discount;
//                    $bestAmount = $amount;
//                }
//            }
//
//            if ($best !== null && $bestAmount > 0) {
//                $details[] = $this->buildDiscountDetail($best, $bestAmount);
//            }
//        }
//
//        // Все стекируемые — добавляем
//        foreach ($stackable as $discount) {
//            $amount = $this->computeDiscountAmount($discount, $masterPrice);
//            if ($amount > 0) {
//                $details[] = $this->buildDiscountDetail($discount, $amount);
//            }
//        }
//
//        return $details;
//    }
//
//    /**
//     * Считает сумму одной скидки.
//     *
//     * percent  — процент от цены мастера
//     * fixed    — фиксированная сумма в рублях
//     *
//     * Учитывает max_discount_amount (ограничение сверху).
//     * Скидка не может превышать цену.
//     */
//    private function computeDiscountAmount(Discount $discount, float $masterPrice): float
//    {
//        if ($discount->type === 'percent') {
//            $amount = $masterPrice * ((float) $discount->value / 100);
//        } else {
//            $amount = (float) $discount->value;
//        }
//
//        // Ограничение максимальной суммы (обычно для percent)
//        if ($discount->max_discount_amount !== null) {
//            $amount = min($amount, (float) $discount->max_discount_amount);
//        }
//
//        // Скидка не больше цены
//        return min(round($amount, 2), $masterPrice);
//    }
//
//    /**
//     * Формирует массив детализации для ответа.
//     */
//    private function buildDiscountDetail(Discount $discount, float $amount): array
//    {
//        return [
//            'id'                => $discount->id,
//            'name'              => $discount->name,
//            'type'              => $discount->type,
//            'value'             => (float) $discount->value,
//            'calculated_amount' => $amount,
//            'is_stackable'      => $discount->is_stackable,
//        ];
//    }
//}