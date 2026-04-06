<?php

namespace App\Filament\Resources\Products;

use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Resources\Products\Pages\ListProducts;
use App\Models\Product;
use Filament\Resources\Resource;
use Illuminate\Support\Str;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    // Slug chứa MSSV của bạn
    protected static ?string $slug = 'sv23810310389-products';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-shopping-bag';

    /**
     * FORM: Cấu hình giao diện nhập liệu
     */
    public static function form($schema): \Filament\Schemas\Schema
    {
        return $schema->schema([
            \Filament\Schemas\Components\Section::make('Thông tin sản phẩm')
                ->schema([
                    \Filament\Forms\Components\TextInput::make('name')
                        ->label('Tên sản phẩm')
                        ->required()
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn($set, $state) => $set('slug', Str::slug($state))),

                    \Filament\Forms\Components\TextInput::make('slug')
                        ->label('Slug')
                        ->required()
                        ->unique(ignoreRecord: true),

                    \Filament\Forms\Components\Select::make('category_id')
                        ->label('Danh mục')
                        ->relationship('category', 'name')
                        ->required()
                        ->searchable(),

                    \Filament\Forms\Components\TextInput::make('price')
                        ->label('Giá bán')
                        ->numeric()
                        ->prefix('VNĐ')
                        ->required(),

                    // --- ĐÂY LÀ PHẦN SỬA LỖI SQL ---
                    \Filament\Forms\Components\TextInput::make('stock_quantity')
                        ->label('Số lượng tồn kho')
                        ->numeric()
                        ->default(0)
                        ->required(),
                    // ------------------------------

                    \Filament\Forms\Components\Toggle::make('is_visible')
                        ->label('Hiển thị')
                        ->default(true),

                    \Filament\Forms\Components\RichEditor::make('description')
                        ->label('Mô tả')
                        ->columnSpanFull(),
                ])->columns(2)
        ]);
    }

    public static function table($table): \Filament\Tables\Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('name')
                    ->label('Tên SP')
                    ->searchable()
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('category.name')
                    ->label('Danh mục'),
                \Filament\Tables\Columns\TextColumn::make('price')
                    ->label('Giá')
                    ->money('VND'),
                \Filament\Tables\Columns\TextColumn::make('stock_quantity')
                    ->label('Tồn kho'),
                \Filament\Tables\Columns\IconColumn::make('is_visible')
                    ->label('Trạng thái')
                    ->boolean(),
            ])
            ->actions([
                // Sử dụng đường dẫn chuẩn để tránh lỗi Class Not Found
                \Filament\Actions\EditAction::make(),
                \Filament\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                \Filament\Actions\BulkActionGroup::make([
                    \Filament\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProducts::route('/'),
            'create' => CreateProduct::route('/create'),
            'edit' => EditProduct::route('/{record}/edit'),
        ];
    }
}