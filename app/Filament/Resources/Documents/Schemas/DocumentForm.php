<?php

namespace App\Filament\Resources\Documents\Schemas;

use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class DocumentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('type')
                ->options([
                    'document' => __('Document'),
                ])
                ->default('document')
                ->required(),
            TextInput::make('title')
                ->maxLength(255)
                ->required(),
            DatePicker::make('date')
                ->native(false)
                ->required()
                ->default(now()),
            Toggle::make('is_safe_for_customer')
                ->label(__('Is Safe for Customer'))
                ->helperText(__('This document is safe to be shared with the customer.'))
                ->columnSpanFull(),
            Fieldset::make(__('Content'))
                ->columnSpanFull()
                ->columns(1)
                ->schema([
                    FileUpload::make('file_location')
                        ->storeFileNamesIn('file_name')
                        // ->maxSize(1024 * 1024 * 10)
                        ->acceptedFileTypes(['application/pdf', 'image/*'])
                        ->disk('s3')
                        ->directory('documents')
                        ->visibility('private')
                        ->downloadable()
                        ->columnSpanFull()
                        ->panelAspectRatio('2:1'),
                ]),
            Textarea::make('description')
                ->columnSpanFull(),
            DatePicker::make('valid_until')
                ->label(__('Valid until'))
                ->nullable(),
            DatePicker::make('delete_at')
                ->label(__('Delete after'))
                ->native(true)
                ->hintActions([
                    Action::make('+1year')
                    ->label(__('In 1 Year'))
                        ->icon('heroicon-m-calendar')
                        ->action(function (Set $set): void {
                            $set('delete_at', now()->addYear()->format('Y-m-d'));
                        }),
                    Action::make('+6years')
                        ->label(__('In 6 Years'))
                        ->icon('heroicon-m-calendar')
                        ->action(function (Set $set): void {
                            $set('delete_at', now()->addYears(6)->endOfYear()->format('Y-m-d'));
                        }),
                    Action::make('+8years')
                        ->label(__('In 8 Years'))
                        ->icon('heroicon-m-calendar')
                        ->action(function (Set $set): void {
                            $set('delete_at', now()->addYears(8)->endOfYear()->format('Y-m-d'));
                        }),
                    Action::make('+10years')
                        ->label(__('In 10 Years'))
                        ->icon('heroicon-m-calendar')
                        ->action(function (Set $set): void {
                            $set('delete_at', now()->addYears(10)->endOfYear()->format('Y-m-d'));
                        }),
                ])
                ->nullable(),
        ]);
    }
}
