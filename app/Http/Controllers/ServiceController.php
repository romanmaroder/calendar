<?php


namespace App\Http\Controllers;

use App\Http\Requests\Service\StoreServiceRequest;
use App\Http\Requests\Service\UpdateServiceRequest;
use App\Services\ServiceGroupService;
use App\Services\ServicePriceScheduleService;
use App\Services\ServiceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ServiceController extends Controller
{
    public function __construct(
        private readonly ServiceService $serviceService,
        private readonly ServiceGroupService $groupService,
        private readonly ServicePriceScheduleService $scheduleService
    ) {
    }

    // --- GET: страницы ---

    public function index(): Response
    {
        return Inertia::render('services/Index', [
            'services' => $this->serviceService->list(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('services/Form', [
            'groups' => $this->groupService->list(),
        ]);
    }

    public function edit(int $id): Response
    {
        return Inertia::render('services/Form', [
            'service' => $this->serviceService->find($id),
            'groups' => $this->groupService->list(),
            'schedules'=>$this->scheduleService->listByService($id),
        ]);
    }

    public function history(int $id): Response
    {
        return Inertia::render('services/History', [
            'service' => $this->serviceService->find($id),
            'history' => $this->serviceService->getHistory($id),
        ]);
    }

    public function masterPricing(Request $request): Response
    {

        $request->validate([
                               'user_id' => 'sometimes|integer|exists:users,id',
                           ]);

        $masters = \App\Models\User::role(['master','manager', 'admin'])
            ->orWhereHas('masterServices') // или любой ваш способ
            ->get(['id', 'name', 'email']);

        $userId = $request->input('user_id', $masters->first()?->id);

        return Inertia::render('services/MasterPricing', [
            'services' => $userId
                ? $this->serviceService->listWithMasterPricing($userId)
                : [],
            'user' => $userId
                ? \App\Models\User::find($userId, ['id', 'name', 'email'])
                : null,
            'masters' => $masters,
        ]);
    }

    // --- POST/PUT/DELETE: действия ---
    // ИСПРАВЛЕНО: методы перенесены из Api\ServiceController.
    // Now возвращают RedirectResponse.
    // changed_by берётся из auth, а не из тела запроса.

    public function store(StoreServiceRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['changed_by'] = $request->user()?->name;

        $this->serviceService->create($data);

        return redirect()
            ->route('services.index')
            ->with('success', 'Услуга создана.');
    }

    public function update(UpdateServiceRequest $request, int $id): RedirectResponse
    {
        $data = $request->validated();
        $data['changed_by'] = $request->user()?->name;

        $this->serviceService->update($id, $data);

        return redirect()
            ->route('services.index')
            ->with('success', 'Услуга обновлена.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->serviceService->delete($id);

        return redirect()
            ->route('services.index')
            ->with('success', 'Услуга удалена.');
    }

    public function storeSchedule(Request $request, int $serviceId): RedirectResponse
    {
        $validated = $request->validate([
                                            'price'            => ['required', 'numeric', 'min:0'],
                                            'effective_from'   => ['required', 'date', 'after:today'],
                                        ]);

        $validated['service_id'] = $serviceId;

        $this->scheduleService->create($validated);

        return redirect()->back()->with('success', 'Подорожание запланировано.');

    }

    public function destroySchedule(int $scheduleId): RedirectResponse
    {
        $this->scheduleService->delete($scheduleId);

        return redirect()->back()->with('success', 'Запланированное подорожание отменено.');
    }
}
