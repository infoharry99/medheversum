<?php

namespace App\Http\Controllers;

use App\Models\AssessmentRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AssessmentController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'parent_name' => ['required', 'string', 'max:120'],
            'child_age' => ['required', 'integer', 'min:2', 'max:18'],
            'phone' => ['required', 'string', 'min:7', 'max:30'],
            'program' => ['required', 'string', 'max:120'],
        ]);

        AssessmentRequest::create($validated);

        $targetRoute = $request->input('redirect_to') === 'contact' ? 'contact' : 'home';

        return redirect()
            ->route($targetRoute)
            ->with('assessment_success', 'Thank you. Our Khatiwala Tank team has received your request and will call you shortly to confirm your slot.');
    }
}
