<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PakaianResource\Pages;
use App\Models\Pakaian;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\ImageColumn;

class PakaianResource extends Resource
{
    protected static ?string $model = Pakaian::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    protected static ?string $navigationLabel = 'Pakaian';
    protected static ?string $pluralLabel = 'Manajemen Pakaian';

    public static function form(Form $form): Form
    {
        return $form->schema([

            TextInput::make('model_pakaian')
                ->label('Model Pakaian')
                ->required()
                ->maxLength(255),

            TextInput::make('nama_pakaian')
                ->label('Nama Pakaian')
                ->required()
                ->maxLength(255),

            FileUpload::make('gambar')
                ->label('Gambar Pakaian')
                ->image()
                ->disk('public')
                ->directory('pakaian')
                ->imagePreviewHeight(150)
                ->maxSize(2048)
                ->nullable(),

            TextInput::make('jumlah_pakaian')
                ->label('Stok')
                ->numeric()
                ->required(),

            TextInput::make('durasi_tambahan')
                ->label('Durasi Tambahan (Hari)')
                ->numeric()
                ->nullable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                ImageColumn::make('gambar')
                    ->label('Foto')
                    ->disk('public')
                    ->circular()
                    ->size(60),

                Tables\Columns\TextColumn::make('model_pakaian')
                    ->label('Model')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('nama_pakaian')
                    ->label('Nama')
                    ->searchable(),

                Tables\Columns\TextColumn::make('jumlah_pakaian')
                    ->label('Stok')
                    ->sortable(),

                Tables\Columns\TextColumn::make('durasi_tambahan')
                    ->label('Durasi Tambahan'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPakaians::route('/'),
            'create' => Pages\CreatePakaian::route('/create'),
            'edit'   => Pages\EditPakaian::route('/{record}/edit'),
        ];
    }
}
