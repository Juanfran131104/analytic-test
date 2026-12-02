<?php

namespace App\Filament\Resources\Exceptions\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ExceptionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('exception_class')
                    ->required(),
                Textarea::make('message')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('file'),
                TextInput::make('line')
                    ->numeric(),
                TextInput::make('url')
                    ->url(),
                Select::make('user_id')
                    ->relationship('user', 'name'),
                Textarea::make('trace')
                    ->columnSpanFull(),
            ]);
    }
}
