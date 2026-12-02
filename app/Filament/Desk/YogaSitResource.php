<?php

namespace App\Filament\Desk;

use App\Filament\Desk\YogaSitResource\Pages;
use App\Models\YogaSit;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class YogaSitResource extends Resource
{
    protected static ?string $model = YogaSit::class;

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';

    protected static ?string $navigationLabel = 'Practice';

    protected static ?string $modelLabel = 'Yoga and Meditation Hindu';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('practice_name')->label('Practice')->required()->maxLength(180),
                Forms\Components\DatePicker::make('sat_on')->label('Date'),
                Forms\Components\TextInput::make('teacher_name')->label('Teacher')->required()->maxLength(180),
                Forms\Components\TextInput::make('minutes')->label('Minutes')->numeric(),
                Forms\Components\Toggle::make('breath_even')->label('Breath even'),
                Forms\Components\Select::make('style')->label('Style')->options(['hatha' => 'Hatha', 'ashtanga' => 'Ashtanga', 'japa' => 'Japa', 'silent' => 'Silent'])->required(),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('practice_name')->label('Practice')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('sat_on')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('teacher_name')->label('Teacher')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('minutes')->label('Minutes')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('breath_even')->label('Breath even')->boolean(),
                Tables\Columns\TextColumn::make('style')->label('Style')->badge()->searchable(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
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
