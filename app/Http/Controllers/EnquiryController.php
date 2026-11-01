<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    /**
     * Store an enquiry from either the contact form or the destination (package) form.
     */
    public function store(Request $request): JsonResponse
    {
        $isTrip = $request->has('destination');

        $rules = [
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50', 'required_without:email'],
            'email' => ['nullable', 'email', 'max:255', 'required_without:phone'],
        ];

        $rules += $isTrip ? [
            'destination' => ['required', 'string', 'max:255'],
            'departure' => ['required', 'date'],
            'return_date' => ['required', 'date', 'after_or_equal:departure'],
            'travellers' => ['required', 'integer', 'min:1', 'max:100'],
            'adults' => ['nullable', 'integer', 'min:0', 'max:100'],
            'children' => ['nullable', 'integer', 'min:0', 'max:100'],
            'trip_type' => ['required', 'string', 'max:100'],
            'preferences' => ['nullable', 'string', 'max:5000'],
            'questions' => ['nullable', 'string', 'max:5000'],
        ] : [
            'programme_interest' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ];

        $data = $request->validate($rules);

        Enquiry::create([
            'form_type' => $isTrip ? 'destination enquiry' : 'general enquiry',
            'full_name' => $data['full_name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'programme_interest' => $isTrip ? $data['destination'] : $data['programme_interest'],
            'message' => $isTrip ? $this->tripSummary($data) : $data['message'],
        ]);

        return response()->json(['ok' => true], 201);
    }

    private function tripSummary(array $data): string
    {
        return implode("\n", [
            'Destination: '.$data['destination'],
            'Departure: '.$data['departure'],
            'Return: '.$data['return_date'],
            'Travellers: '.$data['travellers'],
            'Adults: '.($data['adults'] ?? 'Not specified'),
            'Children: '.($data['children'] ?? 'Not specified'),
            'Trip type: '.$data['trip_type'],
            'Accommodation and other preferences: '.($data['preferences'] ?? ''),
            'Questions: '.($data['questions'] ?? ''),
        ]);
    }
}
