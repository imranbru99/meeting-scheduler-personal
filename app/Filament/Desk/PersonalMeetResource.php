<?php

namespace App\Filament\Desk;

use App\Filament\Desk\PersonalMeetResource\Pages;
use App\Models\PersonalMeet;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PersonalMeetResource extends Resource
{
    protected static ?string $model = PersonalMeet::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Meets';

    protected static ?string $modelLabel = 'Meeting Scheduler Personal';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('person')->label('Person')->required()->maxLength(180),
                Forms\Components\DateTimePicker::make('when_at')->label('When'),
                Forms\Components\TextInput::make('where')->label('Where')->required()->maxLength(180),
                Forms\Components\Textarea::make('need')->label('What you need')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('person')->label('Person')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('when_at')->label('When')->date()->sortable(),
                Tables\Columns\TextColumn::make('where')->label('Where')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('need')->label('What you need')->limit(40)->toggleable(),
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
