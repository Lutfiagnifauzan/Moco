<?php

namespace App\Filament\Pages;

use App\Models\User; // Tambahkan ini
use App\Models\Author;
use Filament\Forms\Form; // Pastikan F kapital
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TextArea;
use Filament\Forms\Components\FileUpload;
use Filament\Pages\Auth\Register as BaseRegister;

class Register extends BaseRegister
{
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                ->label('Nama')
                ->required(),
                TextInput::make('username')
                ->label('Username')
                ->required()
                ->maxLength(255)
                ->unique(Author::class),
                TextInput::make('email')
                ->label('Email')
                ->email()
                ->maxLength(255)
                ->unique(User::class)
                ->required(),
                TextInput::make('password')
                ->label('Password')
                ->password()
                ->minLength(8)
                ->same('passwordConfirmation')
                ->required(),
                TextInput::make('passwordConfirmation')
                ->label('Konfirmasi Password')
                ->password()
                ->minLength(8)
                ->required()
                ->dehydrated(false),
                FileUpload::make('avatars')
                ->label('Avatar')
                ->image()
                ->required()
                ->disk('public')
                ->directory('avatars'),
                TextArea::make('bio')
                ->label('Bio')
                ->maxLength(1000)
                ->rows(3)
                ->required(),
            ])->statePath('data');
    }
}
