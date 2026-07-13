<?php

declare(strict_types=1);

namespace App\Filament\Resources\GroupResource\Pages;

use App\Filament\Resources\GroupResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications;

class EditGroup extends EditRecord
{
    protected static string $resource = GroupResource::class;

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }

    protected function getSavedNotification(): Notifications\Notification
    {
        return Notifications\Notification::make()
            ->success()
            ->title('Group updated')
            ->body('The group has been updated successfully.');
    }
}