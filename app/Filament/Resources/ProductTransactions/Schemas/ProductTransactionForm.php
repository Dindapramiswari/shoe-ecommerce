<?php

namespace App\Filament\Resources\ProductTransactions\Schemas;

use App\Models\PromoCode;
use App\Models\Shoe;
use Filament\Forms\Components\FileUpload;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;
use Symfony\Contracts\Service\Attribute\Required;
use Filament\Forms\Components\Select as select;


use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Filament\Forms\Components\Select as SelectComponent;
use Filament\Forms\Components\TextInput as TextInputComponent;
use Filament\Forms\Components\Textarea as TextAreaComponent;
use Filament\Forms\Components\FileUpload as FileUploadComponent;

use Filament\Forms\Components\ToggleButtons as ToggleButtonsComponent;
use Filament\Forms\Components\Grid as GridComponent;
use Filament\Forms\Components\Wizard as WizardComponent;
use Filament\Forms\Components\Wizard\Step as StepComponent;



class ProductTransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                    Wizard::make([
                    Step::make('Product and Price')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('shoe_id')
                                    ->relationship('shoe', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->live()
                                    ->afterStateUpdated(function ($state, callable $get, callable $set) {
                                        $shoe = Shoe::find($state);
                                        $price = $shoe ? $shoe->price : 0;
                                        $quantity = $get('quantity') ?? 1;
                                        $subtoTalAmount = $price * $quantity;

                                        $set('price', $price);
                                        $set('sub_total_amount', $subtoTalAmount);
                                        $discount = $get('discount_amount') ?? 0;
                                        $grandTotalAmount = $subtoTalAmount - $discount;
                                        $set('grand_total_amount', $grandTotalAmount);

                                        $size = $shoe ? $shoe->sizes->pluck('size', 'id')->toArray() : [];
                                        $set('shoe_size', $size);


                                    })
                                    ->afterStateHydrated(function (callable $get, callable $set, $state) {
                                        $shoeId = $state;
                                        if ($shoeId) {
                                            $shoe = Shoe::find($shoeId);
                                            $size = $shoe ? $shoe->sizes->pluck('size', 'id')->toArray() : [];

                                            $set('shoe_size', $size);
                                        }

                                    }),
                                   Select::make('shoe_size')
                                    ->label('Shoe Size')
                                    ->options(fn (callable $get) => 
                                        Shoe::find($get('shoe_id'))?->sizes()->pluck('size', 'id')->toArray() ?? []
                                    )
                                    ->required()
                                    ->reactive()
                                    ->live(),


                                    TextInput::make('quantity')
                                    ->required()
                                    ->numeric()
                                    ->minValue(1)
                                    ->prefix('Qty ')
                                    -> live()
                                    ->afterStateUpdated(function ($state, callable $get, callable $set) {
                                        $price = $get('price');
                                        $quantity = $state;
                                        $subtoTalAmount = $price * $quantity;
                                        $set('sub_total_amount', $subtoTalAmount);

                                        $discount = $get('discount_amount') ?? 0;
                                        $grandTotalAmount = $subtoTalAmount - $discount;
                                        $set('grand_total_amount', $grandTotalAmount);
                                    }),

                                    Select::make('promo_code_id')
                                    ->relationship('promoCode', 'code')
                                    ->searchable()
                                    ->preload()
                                    ->live()
                                    ->afterStateUpdated(function ($state, callable $get, callable $set) {
                                        $subtoTalAmount = $get('sub_total_amount');
                                        $promoCode = PromoCode::find($state);
                                        $discount = $promoCode ? $promoCode->discount_amount : 0;
                                        $set('discount_amount', $discount);
                                        $grandTotalAmount = $subtoTalAmount - $discount;
                                        $set('grand_total_amount', $grandTotalAmount);
                                    }),

                                    textInput::make('sub_total_amount')
                                    ->required()
                                    ->readOnly()
                                    ->numeric()
                                    ->prefix('IDR'),

                                    TextInput::make('grand_total_amount')
                                    ->required()
                                    ->readOnly()
                                    ->numeric()
                                    ->prefix('IDR'),

                                    TextInput::make('discount_amount')
                                    
                                    ->required()
                                    ->numeric()
                                    ->prefix('IDR'),


                                ])
                                ]),
                    Step::make('Customer Information')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('name')
                                    ->required()
                                    ->maxLength(255),
                                
                                TextInput::make('phone')
                                    ->required()
                                    ->maxLength(20),
                                TextInput::make('email')
                                    ->email()
                                    ->required(),
                                TextArea::make('address')
                                    ->rows(5)
                                    ->required(),
                                TextInput::make('city')
                                    ->required()
                                    ->maxLength(100),
                                TextInput::make('post_code')
                                    ->required()
                                    ->maxLength(20),
                            ]),
                                    
        

                        ]),
                    Step::make('Payment Information')
                    ->schema([
                        textInput::make('booking_trx_id')
                            ->required()
                            ->maxLength(255),
                        ToggleButtons::make('is_paid')
                            ->label('Apakah sudah dibayar?')
                            ->boolean()
                            ->grouped()
                            ->icons ([ 
                                true => 'heroicon-o-pencil',
                                false => 'heroicon-o-clock',
                    ])
                    ->required(),

                    FileUpload::make('proof')
                        ->label('Bukti Pembayaran')
                        ->image()
                        ->required(),
                    ]),
                ])
                ->columnSpan('full')
                ->columns(1)
                ->skippable()
                      
                
            ]);
    }
}
