<?php

namespace App\Http\Controllers;

use App\Http\Requests\ServiceGroup\StoreServiceGroupRequest;
use App\Http\Requests\ServiceGroup\UpdateServiceGroupRequest;
use App\Models\ServiceGroup;
use App\Services\ServiceGroupService;
use App\Services\TranslationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ServiceGroupController extends Controller
{
    public function __construct(
        private readonly ServiceGroupService $groupService
    ) {}

    // --- GET: страницы ---

    public function index(): Response
    {
        return Inertia::render('serviceGroups/Index', [
            'groups' => $this->groupService->listWithServices(),
            'translations'=>TranslationService::forGroupPage()
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('serviceGroups/Create',[
        'translations'=>TranslationService::forGroupCreatePage()]);
    }

    public function edit(int $id): Response
    {
        return Inertia::render('serviceGroups/Edit', [
            'group' => $this->groupService->find($id),
            'translations'=>TranslationService::forGroupEditPage()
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

    public function destroy(int $id)
    {
        $this->groupService->delete($id);

        /*return redirect()
            ->route('service-groups.index')
            ->with('success', 'Категория удалена.');*/
        return response()->json([
            'success' => true,
            'message'=>__('toast.category_removed'),
            'code'=>200
                                ]);
    }

    public function bulkForceDelete(Request $request)
    {
        $ids = $request->input('ids', []);

        ServiceGroup::whereIn('id', $ids)->forceDelete();
        return response()->json([
                                    'success' => true,
                                    'message' => __('toast.categories_removed'),
                                    'count' => count($ids)
                                ]);
    }
}
