<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TestimonialResource\Pages;
use App\Models\Testimonial;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TestimonialResource extends Resource
{
    protected static ?string $model = Testimonial::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-bottom-center-text';
    protected static ?string $navigationGroup = 'Odalar & İçerik';
    protected static ?string $navigationLabel = 'Misafir Yorumları';
    protected static ?string $modelLabel = 'Yorum';
    protected static ?string $pluralModelLabel = 'Misafir Yorumları';
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Misafir Yorumu')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('guest_name')->label('Misafir adı')->required()->maxLength(120),
                    Forms\Components\TextInput::make('location')->label('Şehir / ülke')->maxLength(120),
                    Forms\Components\TextInput::make('stay_type')->label('Konaklama tipi')->maxLength(120)->placeholder('Deniz Manzaralı Suit'),
                    Forms\Components\Select::make('rating')->label('Puan')
                        ->options([5 => '★★★★★', 4 => '★★★★', 3 => '★★★', 2 => '★★', 1 => '★'])
                        ->default(5)->required()->native(false),
                    Forms\Components\Textarea::make('comment')->label('Yorum')->required()->rows(4)->columnSpanFull(),
                    Forms\Components\TextInput::make('avatar_url')->label('Avatar görsel URL')->url()->columnSpanFull(),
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
                Tables\Columns\TextColumn::make('guest_name')->label('Misafir')->searchable()->weight('bold')
                    ->description(fn (Testimonial $t) => $t->location),
                Tables\Columns\TextColumn::make('rating')->label('Puan')
                    ->formatStateUsing(fn (int $state) => str_repeat('★', $state)),
                Tables\Columns\TextColumn::make('comment')->label('Yorum')->limit(60),
                Tables\Columns\IconColumn::make('is_published')->label('Yayında')->boolean(),
            ])
            ->filters([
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
            'index'  => Pages\ListTestimonials::route('/'),
            'create' => Pages\CreateTestimonial::route('/create'),
            'edit'   => Pages\EditTestimonial::route('/{record}/edit'),
        ];
    }
}
