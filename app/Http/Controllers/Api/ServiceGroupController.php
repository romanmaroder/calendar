<?php

// app/Http/Controllers/Web/ServiceGroupController.php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\ServiceGroup\StoreServiceGroupRequest;
use App\Http\Requests\ServiceGroup\UpdateServiceGroupRequest;
use App\Services\ServiceGroupService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ServiceGroupController extends Controller
{
    public function __construct(
        private ServiceGroupService $groupService
    ) {}

    // --- GET: страницы ---

    public function index(): Response
    {
        return Inertia::render('ServiceGroups/Index', [
            'groups' => $this->groupService->listWithServices(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('ServiceGroups/Form');
    }

    public function edit(int $id): Response
    {
        return Inertia::render('ServiceGroups/Form', [
            'group' => $this->groupService->find($id),
        ]);
    }

    // --- POST/PUT/DELETE: действия ---
    // ИСПРАВЛЕНО: методы перенесены из Api\ServiceGroupController.
    // Возвращают RedirectResponse вместо JSON — Inertia требует редирект.

    public function store(StoreServiceGroupRequest $request): RedirectResponse
    {
        $this->groupService->create($request->validated());

        return redirect()
            ->route('service-groups.index')
            ->with('success', 'Категория создана.');
    }

    public function update(UpdateServiceGroupRequest $request, int $id): RedirectResponse
    {
        $this->groupService->update($id, $request->validated());

        return redirect()
            ->route('service-groups.index')
            ->with('success', 'Категория обновлена.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->groupService->delete($id);

        return redirect()
            ->route('service-groups.index')
            ->with('success', 'Категория удалена.');
    }
}
