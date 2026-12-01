<?php

// app/Console/Commands/ApplyScheduledPrices.php

namespace App\Console\Commands;

use App\Services\ServicePriceScheduleService;
use Illuminate\Console\Command;

/**
 * Команда для применения запланированных подорожаний.
 *
 * Запуск вручную (для проверки):
 *   php artisan prices:apply-scheduled
 *
 * Автоматический запуск (через cron):
 *   Каждый день в 00:05 Laravel планировщик вызывает эту команду.
 *
 * Что делает:
 *   1. Находит все расписания, где дата наступила, но цена ещё не обновлена.
 *   2. Обновляет цены услуг.
 *   3. Помечает расписания как применённые.
 *
 * Создание:
 *   php artisan make:command ApplyScheduledPrices
 */
class ApplyScheduledPrices extends Command
{
    /**
     * Сигнатура команды — как вызывать из терминала.
     * prices:apply-scheduled — имя команды.
     */
    protected $signature = 'prices:apply-scheduled';

    /**
     * Описание — видно в списке команд (php artisan list).
     */
    protected $description = 'Применяет запланированные изменения цен услуг';

    public function __construct(
        // Сервис внедряется через DI (dependency injection).
        // Laravel сам создаст сервис со всеми зависимостями.
        private readonly ServicePriceScheduleService $scheduleService,
    ) {
        parent::__construct();
    }

    /**
     * Главный метод команды. Выполняется при запуске.
     *
     * @return int 0 = успех (self::SUCCESS), 1 = ошибка (self::FAILURE)
     */
    public function handle(): int
    {
        // Делегируем всю работу сервису.
        // Команда — только обёртка для запуска из терминала.
        $appliedCount = $this->scheduleService->applyDue();

        // Вывод в терминал (видно, если запускать вручную).
        if ($appliedCount === 0) {
            $this->info('Нет ожидающих изменений цен.');
        } else {
            $this->info("Применено изменений: {$appliedCount}");
        }

        return self::SUCCESS;
    }
}
