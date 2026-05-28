<?php

namespace App\Filament\Resources\Users\Tables;

use App\Filament\Exports\UserExporter;
use App\Filament\Imports\UserImporter;
use Filament\Actions\ExportAction;
use Filament\Actions\ExportBulkAction;
use Filament\Actions\ImportAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(), // Added sortable for better UX
            
                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable()
                    ->sortable(), // Added sortable
            
                TextColumn::make('email_verified_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            
            ->filters([
                // Add filters here if needed
            ])
            
            ->recordActions([
                EditAction::make()
                    ->color('warning')
                    ->icon('heroicon-o-pencil'),

                ViewAction::make()
                    ->color('primary')
                    ->icon('heroicon-o-eye'),
            ])
            
            ->headerActions([
                ImportAction::make()
                    ->importer(UserImporter::class)
                    ->label('Import Users')
                    ->color('success')
                    ->icon('heroicon-o-arrow-up-tray'),
                    
                ExportAction::make()
                    ->exporter(UserExporter::class)
                    ->label('Export All Users')
                    ->color('info')
                    ->icon('heroicon-o-arrow-down-tray'),
            ])
            
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->color('danger')
                        ->icon('heroicon-o-trash'),
                        
                    ExportBulkAction::make()
                        ->exporter(UserExporter::class)
                        ->label('Export Selected')
                        ->color('success')
                        ->icon('heroicon-o-document-arrow-down'),
                ]),
            ]);
    }
}