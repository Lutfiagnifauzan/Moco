<?php

namespace App\Filament\Resources\News\Schemas;

use App\Models\Author;
use App\Models\NewsCategory;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Factories\Relationship;
use Symfony\Contracts\Service\Attribute\Required;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;

use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;


class NewsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('author_id')
                ->options(Author::query()->pluck('username', 'id'))
                ->required()
                ->searchable()
                ->options(function(){
                    $user = auth()->user();
                    if($user->isAdmin()){
                        return Author::pluck('username', 'id');
                    }elseif($user->author){
                        return[$user->author->id => $user->author->username];
                    }
                    return[];
                })
                ->default(function(){
                    $user = auth()->user();
                    return $user->author ? $user->author->id : null;
                })
                ->disabled(function(){
                    $user = auth()->user();
                    return !$user->isAdmin();
                }),
                Select::make('news_category_id')
                ->options(NewsCategory::query()->pluck('title', 'id'))
                ->searchable(),
                TextInput::make('title')
                ->live(onBlur: true)
                ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state)))
                ->required(),
                TextInput::make('slug')->readOnly(),
                FileUpload::make('thumbnail')
                ->disk('public')
                ->directory('thumbnail')
                ->columnSpanFull(),
                RichEditor::make('content')
                ->required()
                ->columnSpanFull(),
                Toggle::make('is_featured')
            ]);
    }
}
