<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DestinationResource\Pages;
use App\Filament\Resources\DestinationResource\RelationManagers;
use App\Models\Destination;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Set;
use Illuminate\Support\Str;

class DestinationResource extends Resource
{
    protected static ?string $model = Destination::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
{
    return $form
        ->schema([
            Select::make('region_id')
                ->label('Wilayah')
                ->relationship('region', 'name')
                ->required(),
            TextInput::make('name')
                ->label('Nama Tempat Wisata')
                ->required()
                ->live(onBlur: true)
                ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state))),
            TextInput::make('slug')
                ->required()
                ->unique(ignoreRecord: true),
            Select::make('category')
                ->label('Kategori')
                ->options([
                    'Alam' => 'Alam',
                    'Kuliner' => 'Kuliner',
                    'Budaya' => 'Budaya',
                    'Unik' => 'Unik',
                ])
                ->required(),
            Textarea::make('description')
                ->label('Deskripsi')
                ->required()
                ->columnSpanFull(),
            TextInput::make('address')
                ->label('Alamat Lengkap')
                ->required()
                ->columnSpanFull(),
            TextInput::make('latitude')
                ->numeric()
                ->required(),
            TextInput::make('longitude')
                ->numeric()
                ->required(),
            FileUpload::make('image')
                ->label('Foto Tempat Wisata')
                ->image()
                ->directory('destinations')
                ->columnSpanFull(),
            Toggle::make('is_unique')
                ->label('Tandai sebagai Tempat Unik / Unggulan'),
        ]);
}

public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\ImageColumn::make('image')->label('Foto'),
            Tables\Columns\TextColumn::make('name')->label('Tempat Wisata')->searchable(),
            Tables\Columns\TextColumn::make('region.name')->label('Wilayah'),
            Tables\Columns\TextColumn::make('category')->label('Kategori')->badge(),
            Tables\Columns\IconColumn::make('is_unique')->label('Unik')->boolean(),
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
            'index' => Pages\ListDestinations::route('/'),
            'create' => Pages\CreateDestination::route('/create'),
            'edit' => Pages\EditDestination::route('/{record}/edit'),
        ];
    }
}
