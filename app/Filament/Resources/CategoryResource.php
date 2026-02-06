<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Filament\Resources\CategoryResource\RelationManagers;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
{
   return $form
        ->schema([
            Forms\Components\Section::make('Kategori Berita')
                ->schema([
                    // Pastikan 'name' tertulis kecil semua dan benar
                    Forms\Components\TextInput::make('name') 
                        ->label('Nama Kategori')
                        ->required() // Ini wajib agar user tidak mengosongkan form
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn ($set, ?string $state) => $set('slug', \Illuminate\Support\Str::slug($state))),
                    
                    Forms\Components\TextInput::make('slug')
                        ->label('Slug URL')
                        ->required(),
                ])
        ]);
}



   public static function table(Table $table): Table
{
    return $table
        ->columns([
            // Kolom ini sudah benar Beb
            Tables\Columns\TextColumn::make('name')
                ->label('Nama Kategori')
                ->searchable()
                ->sortable(),
            Tables\Columns\TextColumn::make('slug')
                ->label('Slug URL'),
        ])
        ->filters([
            //
        ])
        // TAMBAHKAN BAGIAN INI BEB!
        ->actions([
            Tables\Actions\EditAction::make(), // Ini buat munculin tombol Edit
            Tables\Actions\DeleteAction::make(), // Ini buat munculin tombol Hapus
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
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'edit' => Pages\EditCategory::route('/{record}/edit'),
        ];
    }
}
