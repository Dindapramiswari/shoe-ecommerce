<?php

namespace App\Filament\Resources\Shoes\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Fieldset;

use function Laravel\Prompts\text;

class ShoeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                //harusnya pake fieldset
                //section 'Detail'
                TextInput::make('name')
                ->required()
                ->maxLength(255),
                
                TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->prefix('IDR'),
                    
                FileUpload::make('thumbnail')
                    ->image()
                    ->required(),

                Repeater::make('photos')
                    ->relationship('photos')
                    ->schema([
                        FileUpload::make('photo')
                        -> required(),
                    ]),
                Repeater::make('sizes')
                    ->relationship('sizes')
                    ->schema([
                        TextInput::make('size')
                            ->required(),
                    ]),

                //section 'Additional'
                Textarea::make('about')
                    ->required(),
                
                Select::make('is_popular')
                    ->options([
                        true => 'Popular',
                        false => 'Not Popular',
                    ])
                    ->required(),
                Select::make('category_id')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('brand_id')
                    ->relationship('brand', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                
                textInput::make('stock')
                    ->required()
                    ->numeric()
                    ->prefix('Qty'),
                
                
               
            ]);
    }
}
