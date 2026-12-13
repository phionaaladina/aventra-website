<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Password;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Account')
                    ->schema([
                        TextInput::make('name')
                            ->label('Full name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->label('Email address (used to sign in)')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                    ])
                    ->columns(2),
                Section::make('Password')
                    ->description(fn (string $operation): string => $operation === 'create'
                        ? 'At least 8 characters. Share it with them privately; they can change it later.'
                        : 'Leave empty to keep the current password.')
                    ->schema([
                        TextInput::make('password')
                            ->label('Password')
                            ->password()
                            ->revealable()
                            ->rule(Password::min(8))
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->dehydrated(fn (?string $state): bool => filled($state))
                            ->confirmed(),
                        TextInput::make('password_confirmation')
                            ->label('Repeat password')
                            ->password()
                            ->revealable()
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->dehydrated(false),
                    ])
                    ->columns(2),
                Section::make('Sign-in code')
                    ->description('With this on, signing in also asks for a 6-digit code sent to the email address above. Only turn it on once that address is known to receive the website\'s emails (it is safest for each person to turn it on from their own profile, which checks a code arrives). Turn it off here if someone cannot get their code.')
                    ->schema([
                        Toggle::make('has_email_authentication')
                            ->label('Ask for an emailed code at sign-in'),
                    ]),
            ]);
    }
}
