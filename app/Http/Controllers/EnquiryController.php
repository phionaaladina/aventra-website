<?php

namespace App\Http\Controllers;

use App\EnquiryForm;
use App\Models\Enquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EnquiryController extends Controller
{
    /**
     * Store an enquiry from any of the website's forms (contact page, enquiry pop-ups and the flight quote bar).
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate(['form_type' => ['nullable', Rule::enum(EnquiryForm::class)]]);
        $form = EnquiryForm::tryFrom((string) $request->input('form_type')) ?? EnquiryForm::General;

        $data = $request->validate($this->rules($form));

        $interest = $data['interest'] ?? $data['programme_interest'] ?? null;

        Enquiry::create([
            'form_type' => $form->storedName(),
            'full_name' => $data['full_name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'programme_interest' => filled($interest) ? $interest : ($data['destination'] ?? ucfirst($form->storedName())),
            'message' => $this->summary($form, $data),
        ]);

        return response()->json(['ok' => true], 201);
    }

    /**
     * @return array<string, list<mixed>>
     */
    private function rules(EnquiryForm $form): array
    {
        $rules = [
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50', 'required_without:email'],
            'email' => ['nullable', 'email', 'max:255', 'required_without:phone'],
            'interest' => ['nullable', 'string', 'max:255'],
            'programme_interest' => ['nullable', 'string', 'max:255'],
            'message' => [$form === EnquiryForm::General ? 'required' : 'nullable', 'string', 'max:5000'],
        ];

        foreach (array_keys($form->fields()) as $field) {
            $rules[$field] = [in_array($field, $form->requiredFields(), true) ? 'required' : 'nullable', 'string', 'max:1000'];
        }

        foreach (['departure' => 'return_date', 'check_in' => 'check_out'] as $start => $end) {
            if (isset($rules[$start], $rules[$end])) {
                array_push($rules[$start], 'date');
                array_push($rules[$end], 'date', 'after_or_equal:'.$start);
            }
        }

        return $rules;
    }

    /**
     * The enquiry details as "Label: value" lines, followed by the visitor's own message.
     *
     * @param  array<string, mixed>  $data
     */
    private function summary(EnquiryForm $form, array $data): string
    {
        $lines = collect($form->fields())
            ->filter(fn (string $label, string $field): bool => filled($data[$field] ?? null))
            ->map(fn (string $label, string $field): string => "{$label}: {$data[$field]}")
            ->values();

        if (filled($data['message'] ?? null)) {
            $lines->when($lines->isNotEmpty(), fn ($lines) => $lines->push(''))->push($data['message']);
        }

        return $lines->implode("\n");
    }
}
