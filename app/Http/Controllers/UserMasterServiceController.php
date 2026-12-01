<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserMasterService\StoreUserMasterServiceRequest;
use App\Http\Requests\UserMasterService\UpdateUserMasterServiceRequest;
use App\Services\UserMasterServiceService;
use Illuminate\Http\RedirectResponse;

class UserMasterServiceController extends Controller
{
    public function __construct(
        private readonly UserMasterServiceService $masterServiceService
    ) {}

    // ИСПРАВЛЕНИЕ: раньше был API-контроллер с JsonResponse.
    // Теперь Web-контроллер с RedirectResponse — Inertia корректно
    // обрабатывает redirect после store/update/destroy.

    public function store(StoreUserMasterServiceRequest $request): RedirectResponse
    {
        $this->masterServiceService->create($request->validated());

        // Возвращаемся на страницу цен мастера
        return redirect()
            ->route('services.master-pricing', ['user_id' => $request->user_id])
            ->with('success', 'Цена мастера установлена.');
    }

    public function update(UpdateUserMasterServiceRequest $request, int $id): RedirectResponse
    {
        $this->masterServiceService->update($id, $request->validated());

        // ИСПРАВЛЕНИЕ: после обновления возвращаемся на страницу цен мастера.
        // Нужно сохранить текущий user_id для корректного редиректа.
        $record = $this->masterServiceService->find($id);

        return redirect()
            ->route('services.master-pricing', ['user_id' => $record->user_id])
            ->with('success', 'Цена мастера обновлена.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $record = $this->masterServiceService->find($id);
        $userId = $record->user_id;

        $this->masterServiceService->delete($id);

        return redirect()
            ->route('services.master-pricing', ['user_id' => $userId])
            ->with('success', 'Индивидуальная цена удалена — восстановлена базовая.');
    }
}
