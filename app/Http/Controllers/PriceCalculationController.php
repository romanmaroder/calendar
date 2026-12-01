<?php

namespace App\Http\Controllers;

use App\Services\ServiceService;
use Inertia\Inertia;

class PriceCalculationController extends Controller
{
    public function __construct(
        private readonly ServiceService $serviceService
    ) {}

    public function calculate()
    {
        return Inertia::render('priceCalculation/Calculate', [
            'services' => $this->serviceService->listActive(),
            'masters' => \App\Models\User::role(['master', 'admin'])->get(['id', 'name', 'email']),
        ]);
    }
}

