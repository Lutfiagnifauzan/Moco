<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Illuminate\Support\Facades\Hash;

use function Laravel\Prompts\select;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                ->label('Nama')
                ->required()
                ->maxLength(255),
                TextInput::make('email')
                ->label('Email')
                ->email()
                ->required()
                ->maxLength(255)
                ->unique(ignoreRecord: true),
                Select::make('role')
                ->label('Role')
                ->options([
                    'admin'=> 'Admin',
                    'author'=> 'Author',
                ])
                ->required()
                ->default('author'),
                TextInput::make('password')
                ->label('Password')
                ->password()
                ->required(fn(string $context): bool => $context === 'create')
                ->minLength(8)
                ->dehydrated(fn($state) => filled($state))
                ->dehydrateStateUsing(fn($state) => Hash::make($state)),
                Toggle::make('email_verified_at')
                ->label('Email terverifikasi')
                ->dehydrated(false)
                ->afterStateHydrated(function ($component, $state){
                    $component->state($state !== null);
                })
                ->dehydrateStateUsing(function($state){
                    return $state ? now() : null;
                }),
            ]);
    }
}
