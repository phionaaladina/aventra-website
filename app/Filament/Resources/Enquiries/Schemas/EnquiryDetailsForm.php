<?php

namespace App\Filament\Resources\Enquiries\Schemas;

use App\EnquiryForm;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

/**
 * Adding an enquiry by hand (a phone call, WhatsApp message or walk-in) or correcting one's details.
 */
class EnquiryDetailsForm
{
    public const PHONE_OR_WALK_IN = 'phone / walk-in enquiry';

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Who it is from')
                    ->description('Give a phone number or an email address (at least one).')
                    ->schema([
                        TextInput::make('full_name')
                            ->label('Full name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('phone')
                            ->label('Phone / WhatsApp number')
                            ->tel()
                            ->maxLength(50)
                            ->requiredWithout('email'),
                        TextInput::make('email')
                            ->label('Email address')
                            ->email()
                            ->maxLength(255)
                            ->requiredWithout('phone'),
                    ])
                    ->columns(3),
                Section::make('The enquiry')
                    ->schema([
                        Select::make('form_type')
                            ->label('How it came in')
                            ->options(self::sourceOptions())
                            ->default(self::PHONE_OR_WALK_IN)
                            ->required(),
                        TextInput::make('programme_interest')
                            ->label('About')
                            ->placeholder('e.g. Safaris, Air Ticketing, Study Abroad')
                            ->maxLength(255),
                        Textarea::make('message')
                            ->label('Details and message')
                            ->rows(6)
                            ->maxLength(5000)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    /**
     * The website forms plus a choice for enquiries taken by phone or in person.
     *
     * @return array<string, string>
     */
    private static function sourceOptions(): array
    {
        return [self::PHONE_OR_WALK_IN => 'Phone call, WhatsApp or walk-in']
            + collect(EnquiryForm::cases())
                ->mapWithKeys(fn (EnquiryForm $form): array => [$form->storedName() => 'Website: '.$form->storedName()])
                ->all();
    }
}
