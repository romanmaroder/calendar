<?php

namespace App\Http\Controllers;

use App\Services\ServicePriceScheduleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ServicePriceScheduleController extends Controller
{
    public function __construct(
        private readonly ServicePriceScheduleService $scheduleService,
    ) {}

    public function store(Request $request, int $serviceId): RedirectResponse
    {
        $validated = $request->validate([
                                            'price'          => ['required', 'numeric', 'min:0'],
                                            'effective_from' => ['required', 'date', 'after:today'],
                                        ]);

        $validated['service_id'] = $serviceId;

        $this->scheduleService->create($validated);

        return redirect()->back()->with('success', 'Подорожание запланировано.');
    }

    public function destroy(int $scheduleId): RedirectResponse
    {
        $this->scheduleService->delete($scheduleId);

        return redirect()->back()->with('success', 'Запланированное подорожание отменено.');
    }
}
