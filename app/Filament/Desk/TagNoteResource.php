<?php

namespace App\Filament\Desk;

use App\Filament\Desk\TagNoteResource\Pages;
use App\Models\TagNote;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TagNoteResource extends Resource
{
    protected static ?string $model = TagNote::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';

    protected static ?string $navigationLabel = 'Tags';

    protected static ?string $modelLabel = 'Tag Notes';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('title')->label('Title')->required()->maxLength(180),
                Forms\Components\TextInput::make('tag_a')->label('Tag')->required()->maxLength(180),
                Forms\Components\TextInput::make('tag_b')->label('Second tag')->required()->maxLength(180),
                Forms\Components\Textarea::make('body')->label('Body')->rows(4)->columnSpanFull(),
                Forms\Components\Toggle::make('favorite')->label('Favorite'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->label('Title')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('tag_a')->label('Tag')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('tag_b')->label('Second tag')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('body')->label('Body')->limit(40)->toggleable(),
                Tables\Columns\IconColumn::make('favorite')->label('Favorite')->boolean(),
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
