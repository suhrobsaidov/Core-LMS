<?php

declare(strict_types=1);

namespace App\Filament\Resources\GroupResource\Pages;

use App\Filament\Resources\GroupResource;
use Filament\Pages\Actions;
use Filament\Pages\Pages;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications;

class CreateGroup extends CreateRecord
{
    protected static string $resource = GroupResource::class;

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }

    protected function getCreatedNotification(): Notifications\Notification
    {
        return Notifications\Notification::make()
            ->success()
            ->title('Group created')
            ->body('The group has been created successfully.');
    }
}