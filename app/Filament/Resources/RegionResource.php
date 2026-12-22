<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RegionResource\Pages;
use App\Filament\Resources\RegionResource\RelationManagers;
use App\Models\Region;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Set;
use Illuminate\Support\Str;

class RegionResource extends Resource
{
    protected static ?string $model = Region::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
{
    return $form
        ->schema([
            TextInput::make('name')
                ->label('Nama Wilayah')
                ->required()
                ->live(onBlur: true)
                ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state))),
            TextInput::make('slug')
                ->required()
                ->unique(ignoreRecord: true),
            TextInput::make('latitude')
                ->numeric()
                ->required()
                ->placeholder('-7.1180000'),
            TextInput::make('longitude')
                ->numeric()
                ->required()
                ->placeholder('107.4600000'),
            TextInput::make('radius_km')
                ->label('Radius Deteksi (KM)')
                ->numeric()
                ->default(15)
                ->required(),
            ColorPicker::make('theme_color')
                ->label('Warna Tema Wilayah')
                ->default('#10b981')
                ->required(),
            Textarea::make('description')
                ->label('Deskripsi Singkat')
                ->required()
                ->columnSpanFull(),
            Textarea::make('fun_fact')
                ->label('Fun Fact Wilayah')
                ->required()
                ->columnSpanFull(),
            FileUpload::make('hero_image')
                ->label('Foto Hero Wilayah')
                ->image()
                ->directory('regions')
                ->columnSpanFull(),
        ]);
}

public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\ImageColumn::make('hero_image')->label('Foto'),
            Tables\Columns\TextColumn::make('name')->label('Wilayah')->searchable(),
            Tables\Columns\TextColumn::make('radius_km')->label('Radius (KM)'),
            Tables\Columns\ColorColumn::make('theme_color')->label('Tema'),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListRegions::route('/'),
            'create' => Pages\CreateRegion::route('/create'),
            'edit' => Pages\EditRegion::route('/{record}/edit'),
        ];
    }
}
