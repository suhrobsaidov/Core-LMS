<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use Filament\Resources\Pages;
use Filament\Resources\Pages\Page;
use Filament\Resources\Pages\ViewRecord;
use Filament\Resources\Resource;
use Filament\Tables;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

abstract class BaseResource extends Resource
{
    protected static ?string $recordTitleAttribute = 'name';

    public static function getDefaultSort(): ?string
    {
        return 'created_at';
    }

    public static function getDefaultSortDirection(): ?string
    {
        return 'desc';
    }

    public static function getGlobalSearchAttributes(): array
    {
        $attributes = [];
        
        if (static::$recordTitleAttribute) {
            $attributes[] = static::$recordTitleAttribute;
        }

        if (isset(static::$model) && method_exists(static::$model, 'getSearchAttributes')) {
            $attributes = array_merge($attributes, (new static::$model)->getSearchAttributes());
        }

        return array_unique($attributes);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'view' => Pages\ViewRecord::route('/{record}'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }

    protected static function applyGlobalSearchScope(Builder $query): Builder
    {
        if (! static::$recordTitleAttribute) {
            return $query;
        }

        return $query
            ->where(function (Builder $query) {
                foreach (explode(',', static::$recordTitleAttribute) as $attribute) {
                    $query = $query->orWhere($attribute, 'like', '%' . request('globalSearch') . '%');
                }
            });
    }
}