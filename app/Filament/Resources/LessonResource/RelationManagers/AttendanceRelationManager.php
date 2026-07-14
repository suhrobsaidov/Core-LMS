<?php

declare(strict_types=1);

namespace App\Filament\Resources\LessonResource\RelationManagers;

use App\Enums\AttendanceStatus;
use App\Models\Attendance;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AttendanceRelationManager extends RelationManager
{
    protected static string $relationship = 'attendance';

    protected static ?string $recordTitleAttribute = 'id';

    protected static ?string $icon = 'heroicon-o-user-group';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->options(collect(AttendanceStatus::cases())->mapWithKeys(fn ($case) => [$case->value => $case->name]))
                    ->required(),
                Forms\Components\TimePicker::make('arrival_time')
                    ->label('Arrival Time')
                    ->nullable(),
                Forms\Components\Textarea::make('comment')
                    ->label('Comment')
                    ->maxLength(65535)
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('studentProfile.user.name')
                    ->label('Student')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\SelectColumn::make('status')
                    ->label('Status')
                    ->options(collect(AttendanceStatus::cases())->mapWithKeys(fn ($case) => [$case->value => $case->name])),
                Tables\Columns\TextColumn::make('arrival_time')
                    ->label('Arrival Time')
                    ->time('H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('comment')
                    ->label('Comment')
                    ->limit(50)
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(collect(AttendanceStatus::cases())->mapWithKeys(fn ($case) => [$case->value => $case->name])),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
                Tables\Actions\AttachAction::make()
                    ->afterAttach(function ($record, $postData): void {
                        $record->pivot->update($postData);
                    }),
                Tables\Actions\Action::make('markAllPresent')
                    ->label('Mark All Present')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->action(function (): void {
                        $lesson = $this->getOwnerRecord();
                        app(\App\Services\AttendanceService::class)->markAllPresent($lesson, 'present');
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    protected function getTableQuery(): Builder
    {
        return parent::getTableQuery()
            ->with(['studentProfile.user']);
    }
}