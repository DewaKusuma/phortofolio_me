<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\QaPortfolio;
use Illuminate\View\View;

class QualityAssuranceController extends Controller
{
    public function index(): View
    {
        $qaCases = QaPortfolio::published()->get();

        return view('frontend.quality-assurance.index', compact('qaCases'));
    }

    public function show(string $slug): View
    {
        $qaCase = QaPortfolio::published()->where('slug', $slug)->firstOrFail();

        return view('frontend.quality-assurance.show', compact('qaCase'));
    }
}
