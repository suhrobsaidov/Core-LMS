<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Filament\Resources\LessonResource\RelationManagers\AttendanceRelationManager;
use App\Filament\Resources\LessonResource\Pages;
use App\Models\Lesson;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class LessonResource extends Resource
{
    protected static ?string $model = Lesson::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationGroup = 'Learning';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('group_id')
                    ->label('Group')
                    ->relationship('group', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\Select::make('teacher_profile_id')
                    ->label('Teacher')
                    ->relationship('teacherProfile', 'user.name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\TextInput::make('lesson_number')
                    ->label('Lesson Number')
                    ->numeric()
                    ->minValue(1)
                    ->default(1)
                    ->required(),
                Forms\Components\DatePicker::make('lesson_date')
                    ->label('Lesson Date')
                    ->default(now())
                    ->required(),
                Forms\Components\TextInput::make('topic')
                    ->label('Topic')
                    ->maxLength(255)
                    ->required(),
                Forms\Components\Textarea::make('objectives')
                    ->label('Objectives')
                    ->maxLength(65535)
                    ->columnSpanFull(),
                Forms\Components\Textarea::make('homework_summary')
                    ->label('Homework Summary')
                    ->maxLength(65535)
                    ->columnSpanFull(),
                Forms\Components\Textarea::make('notes')
                    ->label('Notes')
                    ->maxLength(65535)
                    ->columnSpanFull(),
                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->options([
                        'planned' => 'Planned',
                        'conducted' => 'Conducted',
                        'cancelled' => 'Cancelled',
                    ])
                    ->default('planned')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('group.name')
                    ->label('Group')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('teacherProfile.user.name')
                    ->label('Teacher')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('lesson_number')
                    ->label('Lesson #')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('lesson_date')
                    ->label('Date')
                    ->date('M d, Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('topic')
                    ->label('Topic')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('attendance_count')
                    ->label('Attendance')
                    ->getStateUsing(fn (Lesson $record) => $record->attendance()->count())
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created Date')
                    ->dateTime('M d, Y')
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'planned' => 'Planned',
                        'conducted' => 'Conducted',
                        'cancelled' => 'Cancelled',
                    ]),
                Tables\Filters\SelectFilter::make('group_id')
                    ->label('Group')
                    ->searchable()
                    ->preload()
                    ->options(fn () => \App\Models\Group::where('status', 'active')->pluck('name', 'id')),
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\RestoreAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                ]),
            ])
            ->defaultSort('lesson_date', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            AttendanceRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLessons::route('/'),
            'create' => Pages\CreateLesson::route('/create'),
            'view' => Pages\ViewLesson::route('/{record}'),
            'edit' => Pages\EditLesson::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);

        if (auth()->check() && auth()->user()->hasRole('teacher')) {
            /** @var User|null $user */
            $user = auth()->user();
            $teacherProfileId = $user->teacherProfile->id ?? null;

            if ($teacherProfileId) {
                $query->where('teacher_profile_id', $teacherProfileId);
            }
        }

        return $query;
    }
}