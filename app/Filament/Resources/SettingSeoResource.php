<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SettingSeoResource\Pages;
use App\Filament\Resources\SettingSeoResource\RelationManagers;
use App\Models\SettingSeo;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SettingSeoResource extends Resource
{
    protected static ?string $model = SettingSeo::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
{
    return $form
        ->schema([
            // Pastikan 'site_name' sesuai dengan di database
            Forms\Components\TextInput::make('site_name')
                ->label('Nama Website')
                ->required(),

            // Kolom 'meta_title' yang bikin error tadi harus ada di sini
            Forms\Components\TextInput::make('meta_title')
                ->label('Judul SEO (Meta Title)')
                ->required(),

            Forms\Components\Textarea::make('meta_description')
                ->label('Deskripsi SEO')
                ->required(),

            Forms\Components\TextInput::make('keywords')
                ->label('Kata Kunci (Pisahkan dengan koma)')
                ->required(),

            Forms\Components\FileUpload::make('favicon')
                ->label('Logo/Favicon')
                ->image()
                ->disk('public'),
        ]);
}
    public static function table(Table $table): Table
{
    return $table
        ->columns([
            // Memunculkan kolom Nama Website di tabel
            Tables\Columns\TextColumn::make('site_name')
                ->label('Nama Website')
                ->searchable(),

            // Memunculkan kolom Judul SEO
            Tables\Columns\TextColumn::make('meta_title')
                ->label('Judul SEO')
                ->limit(30),

            // Memunculkan kolom Tanggal Update terakhir
            Tables\Columns\TextColumn::make('updated_at')
                ->label('Terakhir Diubah')
                ->dateTime()
                ->sortable(),
        ])
        ->filters([
            //
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
        ])
        ->bulkActions([
            Tables\Actions\BulkActionGroup::make([
                Tables\Actions\DeleteBulkAction::make(),
            ]),
        ]);
}

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSettingSeos::route('/'),
            'create' => Pages\CreateSettingSeo::route('/create'),
            'edit' => Pages\EditSettingSeo::route('/{record}/edit'),
        ];
    }
}
