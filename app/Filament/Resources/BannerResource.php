<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BannerResource\Pages;
use App\Filament\Resources\BannerResource\RelationManagers;
use App\Models\Banner;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class BannerResource extends Resource
{
    protected static ?string $model = Banner::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
{
    return $form
        ->schema([
            Forms\Components\FileUpload::make('image')
                ->image()
                ->disk('public') // Pastikan pakai disk public ya Beb!
                ->required(),
            Forms\Components\TextInput::make('title')
                ->required(),
            Forms\Components\TextInput::make('link'),
            Forms\Components\Toggle::make('is_active')
                ->label('Aktifkan Banner')
                ->default(true),
        ]);
}

public static function table(Table $table): Table
{
    return $table
        ->columns([
            // 1. Munculkan Foto Banner
            Tables\Columns\ImageColumn::make('image')
                ->label('Banner')
                ->disk('public'), 

            // 2. Munculkan Judul
            Tables\Columns\TextColumn::make('title')
                ->label('Judul Banner')
                ->searchable(),

            // 3. Munculkan Status Aktif
            Tables\Columns\IconColumn::make('is_active')
                ->label('Status')
                ->boolean(),
        ])
        ->filters([
            //
        ])
        ->actions([
            // 4. Munculkan Tombol Edit biar gak hilang lagi Beb!
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListBanners::route('/'),
            'create' => Pages\CreateBanner::route('/create'),
            'edit' => Pages\EditBanner::route('/{record}/edit'),
        ];
    }
}
