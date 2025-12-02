<?php

namespace App\Filament\Exports;

use App\Models\User;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Filament\Notifications\Notification;
use Illuminate\Support\Number;

class UserExporter extends Exporter
{
    protected static ?string $model = User::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')
                ->label('User ID'),
            ExportColumn::make('name')
                ->label('Full Name'),
            ExportColumn::make('email')
                ->label('Email Address')
                ->formatStateUsing(fn($state) => strtolower($state)),
            ExportColumn::make('role')
                ->label('Role')
                ->formatStateUsing(fn(string $state) => ucfirst($state)), // Format role as capitalized
            ExportColumn::make('email_verified_at')
                ->label('Email Verified')
                ->formatStateUsing(fn($state) => $state ? 'Yes' : 'No'), // Show Yes/No instead of timestamp
            ExportColumn::make('created_at')
                ->label('Join Date')
                ->formatStateUsing(fn($state) => $state?->format('Y-m-d')),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Your user export has completed and ' . Number::format($export->successful_rows) . ' ' . str('row')->plural($export->successful_rows) . ' exported.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to export.';
        }

        return $body;
    }

    public static function getCompletedNotification(Export $export): ?Notification
    {
        return Notification::make()
            ->title('User Export')
            ->body(self::getCompletedNotificationBody($export))
            ->success()
            ->send();
    }
}
