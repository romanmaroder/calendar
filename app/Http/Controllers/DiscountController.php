<?php

namespace App\Http\Controllers;

use App\Http\Requests\Discount\StoreDiscountRequest;
use App\Http\Requests\Discount\UpdateDiscountRequest;
use App\Services\DiscountService;
use App\Services\ServiceGroupService;
use App\Services\ServiceService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class DiscountController extends Controller
{
    public function __construct(
        private readonly DiscountService $discountService,
        private readonly ServiceService $serviceService,
        private readonly ServiceGroupService $groupService
    ) {
    }

    // --- GET: страницы ---

    public function index(): Response
    {
        return Inertia::render('discounts/Index', [
            'discounts' => $this->discountService->list(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('discounts/Form', [
            'services' => $this->serviceService->listActive(),
            'groups' => $this->groupService->list(),
            'masters' => \App\Models\User::role(['master','manager', 'admin'])->get(['id', 'name', 'email']),
        ]);
    }

    public function edit(int $id): Response
    {
        return Inertia::render('discounts/Form', [
            'discount' => $this->discountService->find($id),
            'services' => $this->serviceService->listActive(),
            'groups' => $this->groupService->list(),
            'masters' => \App\Models\User::role(['master','manager', 'admin'])->get(['id', 'name', 'email']),
        ]);
    }

    // --- POST/PUT/DELETE: действия ---
    // ИСПРАВЛЕНО: перенесены из Api\DiscountController.

    public function store(StoreDiscountRequest $request): RedirectResponse
    {
        $this->discountService->create($request->validated());

        return redirect()
            ->route('discounts.index')
            ->with('success', 'Скидка создана.');
    }

    public function update(UpdateDiscountRequest $request, int $id): RedirectResponse
    {
        $this->discountService->update($id, $request->validated());

        return redirect()
            ->route('discounts.index')
            ->with('success', 'Скидка обновлена.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->discountService->delete($id);

        return redirect()
            ->route('discounts.index')
            ->with('success', 'Скидка удалена.');
    }
}
