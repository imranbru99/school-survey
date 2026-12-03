<?php

namespace App\Filament\Books;

use App\Filament\Books\SchoolSurveyCrewResource\Pages;
use App\Models\SchoolSurveyCrew;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SchoolSurveyCrewResource extends Resource
{
    protected static ?string $model = SchoolSurveyCrew::class;

    protected static ?string $navigationIcon = 'heroicon-o-identification';

    protected static ?string $navigationLabel = 'Crew · Santiago';

    protected static ?string $modelLabel = 'Crew · Santiago';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('station_name')->label('Station')->required()->maxLength(180),
                Forms\Components\TextInput::make('skill_name')->label('Skill')->required()->maxLength(180),
                Forms\Components\TextInput::make('emergency_name')->label('Emergency contact')->required()->maxLength(180),
                Forms\Components\TextInput::make('hourly_rate')->label('Hourly rate')->numeric(),
                Forms\Components\TextInput::make('hours_week')->label('Hours this week')->numeric(),
                Forms\Components\Toggle::make('active_crew')->label('Active'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('station_name')->label('Station')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('skill_name')->label('Skill')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('emergency_name')->label('Emergency contact')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('hourly_rate')->label('Hourly rate')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('hours_week')->label('Hours this week')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('active_crew')->label('Active')->boolean(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
