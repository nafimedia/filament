<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DateTimePicker;

class UserForm
{
    public static function configure(Form $form): Form
    {
        return $form->schema([
            TextInput::make('name')
                ->required()
                ->maxLength(255),

            TextInput::make('email')
                ->email()
                ->unique(ignoreRecord: true)
                ->required(),

            TextInput::make('password')
                ->password()
                ->dehydrateStateUsing(fn ($state) => ! empty($state) ? bcrypt($state) : null)
                ->required(fn (string $operation) => $operation === 'create')
                ->maxLength(255),

            // Role selection (dari HexaLite / Spatie Permission)
            Select::make('roles')
                ->label(__('Role Name'))
                ->relationship('roles', 'name')
                ->multiple()   // bisa pilih lebih dari 1 role
                ->preload()
                ->searchable()
                ->required(),

            DateTimePicker::make('email_verified_at')
                ->label('Verified At')
                ->default(now()),
        ]);
    }
}
