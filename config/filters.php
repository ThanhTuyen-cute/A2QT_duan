<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Size Mapping Configuration
    |--------------------------------------------------------------------------
    | Map subcategories to their appropriate size types
    */
    'size_mapping' => [
        'clothing' => ['S', 'M', 'L', 'XL', 'XXL'],
        'shoes' => ['36', '37', '38', '39', '40', '41', '42', '43'],
        'onesize' => ['One size'],
        
        'map' => [
            // Áo
            'ao-thun' => 'clothing',
            'ao-so-mi' => 'clothing',
            'ao-sweater' => 'clothing',
            'ao-cardigan' => 'clothing',
            'ao-hoodie' => 'clothing',
            'ao-khoac' => 'clothing',
            'ao-kieu' => 'clothing',
            'ao-crop-top' => 'clothing',
            'ao-khoac-ngoai' => 'clothing',
            'ao-khoac-blazer' => 'clothing',
            'ao-khoac-jean' => 'clothing',
            
            // Quần
            'quan-short' => 'clothing',
            'quan-tay' => 'clothing',
            'quan-jeans' => 'clothing',
            'quan-kaki' => 'clothing',
            'vay' => 'clothing',
            
            // Giày
            'giay-sneaker' => 'shoes',
            'giay-sandal' => 'shoes',
            'giay-boots' => 'shoes',
            
            // Phụ kiện
            'trang-suc' => 'onesize',
            'dong-ho' => 'onesize',
            'tui-balo' => 'onesize',
            'that-lung' => 'onesize',
            'mu' => 'onesize',
            'kinh' => 'onesize',
            'phu-kien-nho' => 'onesize',
        ]
    ],

    /*
    |--------------------------------------------------------------------------
    | Price Range Filters
    |--------------------------------------------------------------------------
    */
    'price_ranges' => [
        '0-200000' => 'Dưới 200.000 VNĐ',
        '200000-500000' => '200.000 - 500.000 VNĐ',
        '500000-1000000' => '500.000 - 1.000.000 VNĐ',
        '1000000-999999999' => 'Trên 1.000.000 VNĐ',
    ],
];