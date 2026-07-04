<?php

namespace App\Filament\Resources\Links\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LinksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('short_url')
                    ->label('Короткая ссылка')
                    ->copyable(),
                TextColumn::make('original_url')
                    ->label('Оригинальный URL')
                    ->limit(50),
                TextColumn::make('clicks_count')
                    ->label('Переходов')
                    ->counts('clicks'),
                TextColumn::make('created_at')
                    ->label('Создана')
                    ->dateTime(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
