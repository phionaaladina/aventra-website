<?php

namespace App\Http\Controllers;

use App\Cms\EnquiryEmails;
use App\EnquiryForm;
use App\Filament\Resources\Enquiries\EnquiryResource;
use App\Models\Enquiry;
use App\Models\User;
use App\Notifications\NewEnquiryReceived;
use Filament\Actions\Action;
use Filament\Notifications\Notification as FilamentNotification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rule;
use Throwable;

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

        $enquiry = Enquiry::create([
            'form_type' => $form->storedName(),
            'full_name' => $data['full_name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'programme_interest' => filled($interest) ? $interest : ($data['destination'] ?? ucfirst($form->storedName())),
            'message' => $this->summary($form, $data),
        ]);

        $this->tellTheTeam($enquiry);

        return response()->json(['ok' => true], 201);
    }

    /**
     * Email the office (Site-wide settings → Enquiry emails) and add it to the admin's notification bell.
     * A mail problem is logged but never stops the visitor's enquiry from being saved.
     */
    private function tellTheTeam(Enquiry $enquiry): void
    {
        try {
            $recipients = EnquiryEmails::recipients();
            if ($recipients !== []) {
                Notification::route('mail', $recipients)->notify(new NewEnquiryReceived($enquiry));
            }
        } catch (Throwable $exception) {
            report($exception);
        }

        FilamentNotification::make()
            ->title("New enquiry from {$enquiry->full_name}")
            ->body($enquiry->programme_interest)
            ->icon(Heroicon::OutlinedInboxArrowDown)
            ->iconColor('primary')
            ->actions([
                Action::make('open')
                    ->label('Open')
                    ->button()
                    ->url(EnquiryResource::getUrl('view', ['record' => $enquiry], panel: 'admin'))
                    ->markAsRead(),
            ])
            ->sendToDatabase(User::all());
    }

    /**
     * @return array<string, list<mixed>>
     */
    private function rules(EnquiryForm $form): array
    {
        $rules = [
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => [$form->needsPhoneAndEmail() ? 'required' : 'nullable', 'string', 'max:50', 'required_without:email'],
            'email' => [$form->needsPhoneAndEmail() ? 'required' : 'nullable', 'email', 'max:255', 'required_without:phone'],
            'interest' => ['nullable', 'string', 'max:255'],
            'programme_interest' => ['nullable', 'string', 'max:255'],
            'message' => [$form->needsMessage() ? 'required' : 'nullable', 'string', 'max:5000'],
        ];

        foreach (array_keys($form->fields()) as $field) {
            $rules[$field] = [in_array($field, $form->requiredFields(), true) ? 'required' : 'nullable', 'string', 'max:1000'];
        }

        if (isset($rules['date_of_birth'])) {
            array_push($rules['date_of_birth'], 'date', 'before:today');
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
