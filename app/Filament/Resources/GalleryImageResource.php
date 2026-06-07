<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GalleryImageResource\Pages;
use App\Models\GalleryImage;
use Filament\Forms;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Table;

class GalleryImageResource extends Resource
{
    protected static ?string $model = GalleryImage::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static ?string $navigationGroup = 'Odalar & İçerik';
    protected static ?string $navigationLabel = 'Galeri';
    protected static ?string $modelLabel = 'Galeri Görseli';
    protected static ?string $pluralModelLabel = 'Galeri';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Galeri Görseli')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('title')->label('Başlık')->maxLength(255),
                    Forms\Components\Select::make('category')
                        ->label('Kategori')->options(GalleryImage::CATEGORIES)->default('rooms')->required()->native(false),
                    SpatieMediaLibraryFileUpload::make('image')->label('Görsel')->collection('image')
                        ->image()->imageEditor()->maxSize(5120)->columnSpanFull(),
                    Forms\Components\TextInput::make('image_url')->label('Yedek görsel URL')->url()->columnSpanFull()
                        ->helperText('Medya yüklenmediyse kullanılır.'),
                    Forms\Components\TextInput::make('sort_order')->label('Sıra')->numeric()->default(0),
                    Forms\Components\Toggle::make('is_published')->label('Yayında')->default(true)->inline(false),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                SpatieMediaLibraryImageColumn::make('image')->label('Görsel')->collection('image')->height(56),
                Tables\Columns\TextColumn::make('title')->label('Başlık')->searchable()->placeholder('—'),
                Tables\Columns\TextColumn::make('category')->label('Kategori')->badge()
                    ->formatStateUsing(fn ($state) => GalleryImage::CATEGORIES[$state] ?? $state),
                Tables\Columns\IconColumn::make('is_published')->label('Yayında')->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')->label('Kategori')->options(GalleryImage::CATEGORIES),
                Tables\Filters\TernaryFilter::make('is_published')->label('Yayında'),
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
            'index'  => Pages\ListGalleryImages::route('/'),
            'create' => Pages\CreateGalleryImage::route('/create'),
            'edit'   => Pages\EditGalleryImage::route('/{record}/edit'),
        ];
    }
}
