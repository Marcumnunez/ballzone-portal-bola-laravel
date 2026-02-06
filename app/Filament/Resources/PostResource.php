<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;
use App\Filament\Resources\PostResource\RelationManagers;
use App\Models\Post;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Set;
use Illuminate\Support\Str;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
{
    return $form
        ->schema([
            // Sisi Kiri: Konten Utama (Lebar 2/3)
            Forms\Components\Group::make()
                ->schema([
                    Forms\Components\Section::make('Konten Halaman')
                        ->schema([
                            Forms\Components\TextInput::make('title')
                                ->label('Judul Halaman')
                                ->required()
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state))),
                            
                            Forms\Components\TextInput::make('slug')
                                ->label('Slug URL')
                                ->required()
                                ->unique(ignoreRecord: true),

                            Forms\Components\Select::make('category_id')
                            ->label('Kategori Berita')
                            ->relationship('category', 'name') // Menghubungkan ke tabel categories
                            ->searchable()
                            ->preload()
                            ->required(),

                            Forms\Components\RichEditor::make('content')
                                ->label('Isi Konten Halaman')
                                ->required()
                                ->columnSpanFull(),

                            Forms\Components\FileUpload::make('image')
                                ->label('Gambar Utama (Opsional)')
                                ->image()
                                ->directory('posts'),
                        ]),
                ])
                ->columnSpan(['lg' => 2]),

            // Sisi Kanan: Pengaturan & SEO (Lebar 1/3)
            Forms\Components\Group::make()
                ->schema([
                    Forms\Components\Section::make('Pengaturan & SEO')
                        ->schema([
                            Forms\Components\Toggle::make('is_published')
                                ->label('Publikasikan Halaman')
                                ->default(true),

                            Forms\Components\DateTimePicker::make('published_at')
                                ->label('Tanggal Publikasi')
                                ->default(now()),

                            Forms\Components\TextInput::make('meta_title')
                                ->label('Meta Title SEO'),

                            Forms\Components\Textarea::make('meta_description')
                                ->label('Meta Deskripsi SEO')
                                ->rows(3),

                            Forms\Components\TextInput::make('meta_keywords')
                                ->label('Kata Kunci SEO'),
                        ]),
                ])
                ->columnSpan(['lg' => 1]),
        ])
        ->columns(3); // Membagi layout menjadi 3 kolom total
}

public static function table(Table $table): Table
{
    return $table
        ->columns([
            // 1. TAMBAHKAN DISK('PUBLIC') BIAR FOTO MUNCUL
            Tables\Columns\ImageColumn::make('image')
                ->label('Foto')
                ->disk('public'), 

            Tables\Columns\TextColumn::make('title')
                ->label('Judul Berita')
                ->searchable(),

            Tables\Columns\TextColumn::make('category.name')
                ->label('Kategori'),

            Tables\Columns\IconColumn::make('is_published')
                ->label('Status')
                ->boolean(),
        ])
        ->filters([
            //
        ])
        // 2. TAMBAHKAN INI BIAR TOMBOL EDIT MUNCUL DI SEBELAH KANAN!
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
    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}
