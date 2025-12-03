<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class SaleProductsSeeder extends Seeder
{
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Product::truncate();
        
        $productsToSeed = [
            
            // ==================== SẢN PHẨM NỮ ====================
            
            // 1. Quần Short Nữ Basic (Gộp 2 màu Trắng & Đen vào 1 sản phẩm)
            [
                'name' => 'Quần Short Nữ Kaki Basic',
                'description' => 'Quần short nữ phom dáng năng động, chất liệu thoải mái, dễ phối đồ.',
                'long_description' => "- Chất liệu: Kaki thun dày dặn, co giãn nhẹ, thấm hút mồ hôi tốt.\n- Thiết kế: Cạp cao tôn dáng, ống rộng thoải mái, che khuyết điểm đùi.\n- Màu sắc: Trắng thanh lịch và Đen cá tính, dễ dàng mix với mọi loại áo.\n- Phù hợp: Đi chơi, dạo phố, đi biển hoặc mặc nhà.",
                'price' => 280000,
                'sale_price' => 196000,
                'is_sale' => true,
                'is_new_arrival' => false,
                'images' => [
                    'default' => 'Quan_short_nu_trang_1.jpg',
                    'colors' => [
                        'Trắng' => ['Quan_short_nu_trang_1.jpg', 'Quan_short_nu_trang_2.jpg', 'Quan_short_nu_trang_3.jpg'],
                        'Đen' => ['Quan_short_nu_den_thun_1.jpg', 'Quan_short_nu_den_thun_3.jpg', 'Quan_short_nu_den_thun_4.jpg']
                    ]
                ],
                'category_slug' => 'nu',
                'subcategory_slug' => 'quan-short',
                'colors' => ['Trắng', 'Đen'],
                'sizes' => ['S', 'M', 'L'],
                'tags' => ['sale'],
                'track_inventory' => true,
                'inventory' => [
                    'Trắng-S' => 20, 'Trắng-M' => 25, 'Trắng-L' => 15,
                    'Đen-S' => 20, 'Đen-M' => 25, 'Đen-L' => 15,
                ],
            ],

            // 2. Váy Jean Dài Nữ (Tách riêng dòng váy dài)
            [
                'name' => 'Váy Jean Dài Nữ Xẻ Tà',
                'description' => 'Váy jean dáng dài, thiết kế xẻ tà quyến rũ, chất denim mềm.',
                'long_description' => "- Chất liệu: Denim cotton cao cấp, giữ form tốt, không bai dão.\n- Thiết kế: Dáng dài qua gối (Midi), xẻ tà sau tạo sự thuận tiện khi di chuyển và nét quyến rũ ngầm.\n- Phong cách: Vintage pha lẫn hiện đại, cực chất khi phối cùng boot hoặc sneaker.\n- Thích hợp: Đi làm, đi học, hẹn hò cafe.",
                'price' => 450000,
                'sale_price' => 315000,
                'is_sale' => true,
                'is_new_arrival' => false,
                'images' => [
                    'default' => 'Vay_jean_dai_nu_den_1.jpg',
                    'colors' => [
                        'Đen' => ['Vay_jean_dai_nu_den_1.jpg', 'Vay_jean_dai_nu_den_2.jpg', 'Vay_jean_dai_nu_den_3.jpg']
                    ]
                ],
                'category_slug' => 'nu',
                'subcategory_slug' => 'vay',
                'colors' => ['Đen'],
                'sizes' => ['S', 'M', 'L'],
                'tags' => ['new'],
                'track_inventory' => true,
                'inventory' => [
                    'Đen-S' => 10, 'Đen-M' => 15, 'Đen-L' => 10
                ],
            ],

            // 3. Váy Ngắn Jean Nữ (Tách riêng dòng váy ngắn)
            [
                'name' => 'Váy Jean Ngắn Chữ A',
                'description' => 'Chân váy jean ngắn dáng chữ A trẻ trung, hack dáng cực đỉnh.',
                'long_description' => "- Chất liệu: Jean giấy mềm mại, thoáng mát.\n- Thiết kế: Form chữ A giúp eo thon gọn và tạo hiệu ứng kéo dài chân.\n- Tiện ích: Có quần lót bảo hộ bên trong, an toàn khi vận động.\n- Mix & Match: Hoàn hảo với áo croptop, áo thun oversized.",
                'price' => 350000,
                'sale_price' => null,
                'is_sale' => false,
                'is_new_arrival' => true,
                'images' => [
                    'default' => 'Vay_ngan_jean_nu_den_1.jpg',
                    'colors' => [
                        'Đen' => ['Vay_ngan_jean_nu_den_1.jpg', 'Vay_ngan_jean_nu_den_3.jpg']
                    ]
                ],
                'category_slug' => 'nu',
                'subcategory_slug' => 'vay',
                'colors' => ['Đen'],
                'sizes' => ['S', 'M', 'L'],
                'tags' => ['new'],
                'track_inventory' => true,
                'inventory' => [
                    'Đen-S' => 15, 'Đen-M' => 20, 'Đen-L' => 12
                ],
            ],

            // 4. Áo Khoác Cardigan (Gộp 2 màu)
            [
                'name' => 'Áo Khoác Cardigan Len Mỏng',
                'description' => 'Áo khoác cardigan len mỏng nhẹ, phong cách Hàn Quốc dịu dàng.',
                'long_description' => "- Chất liệu: Len dệt kim mỏng nhẹ, bề mặt mềm mịn, không gây ngứa.\n- Màu sắc: Trắng tinh khôi và Xanh dương pastel ngọt ngào.\n- Công dụng: Chống nắng nhẹ hoặc giữ ấm trong phòng máy lạnh.\n- Phong cách: Nữ tính, tiểu thư, dễ dàng khoác ngoài váy dây hoặc áo hai dây.",
                'price' => 320000,
                'sale_price' => 280000,
                'is_sale' => true,
                'is_new_arrival' => false,
                'images' => [
                    'default' => 'Ao_khoac_cardian_nu_trang_1.jpg',
                    'colors' => [
                        'Trắng' => ['Ao_khoac_cardian_nu_trang_1.jpg', 'Ao_khoac_cardian_nu_trang_2.jpg'],
                        'Xanh dương' => ['Ao_khoac_cardian_nu_xanhduong_1.jpg', 'Ao_khoac_cardian_nu_xanhduong_2.jpg']
                    ]
                ],
                'category_slug' => 'nu',
                'subcategory_slug' => 'ao-cardigan',
                'colors' => ['Trắng', 'Xanh dương'],
                'sizes' => ['Free Size'],
                'tags' => ['sale'],
                'track_inventory' => true,
                'inventory' => [
                    'Trắng-Free Size' => 30, 
                    'Xanh dương-Free Size' => 30
                ],
            ],

            // 5. Áo Thun Tay Ngắn Nữ (Hồng)
            [
                'name' => 'Áo Thun Nữ Tay Ngắn Pinky',
                'description' => 'Áo thun cotton màu hồng pastel ngọt ngào, in hình dễ thương.',
                'long_description' => "- Chất liệu: 100% Cotton 2 chiều, thoáng mát, thấm hút mồ hôi tuyệt đối.\n- Họa tiết: In hình graphic sắc nét, không bong tróc khi giặt.\n- Form dáng: Regular fit vừa vặn, không quá rộng cũng không quá ôm.\n- Màu sắc: Hồng phấn tôn da, mang lại vẻ ngoài tươi trẻ.",
                'price' => 180000,
                'sale_price' => null,
                'is_sale' => false,
                'is_new_arrival' => true,
                'images' => [
                    'default' => 'ao_thun_tay_ngan_nu_hong_1.jpg',
                    'colors' => [
                        'Hồng' => ['ao_thun_tay_ngan_nu_hong_1.jpg', 'ao_thun_tay_ngan_nu_hong_2.jpg', 'ao_thun_tay_ngan_nu_hong_3.jpg']
                    ]
                ],
                'category_slug' => 'nu',
                'subcategory_slug' => 'ao-thun',
                'colors' => ['Hồng'],
                'sizes' => ['S', 'M', 'L'],
                'tags' => ['new'],
                'track_inventory' => true,
                'inventory' => [
                    'Hồng-S' => 25, 'Hồng-M' => 30, 'Hồng-L' => 20
                ],
            ],

            // 6. Yếm Nữ Ngắn (Xanh Dương)
            [
                'name' => 'Váy Yếm Jean Nữ Túi Hộp',
                'description' => 'Váy yếm jean năng động, phối cùng áo thun cực xinh xắn.',
                'long_description' => "- Chất liệu: Jean dày dặn, đứng form.\n- Thiết kế: Dạng yếm váy ngắn, có túi hộp phía trước tiện lợi và cá tính.\n- Phối đồ: \"Cặp bài trùng\" với áo phông trắng hoặc áo croptop.\n- Phù hợp: Đi dã ngoại, chụp ảnh kỷ yếu, đi chơi cuối tuần.",
                'price' => 380000,
                'sale_price' => null,
                'is_sale' => false,
                'is_new_arrival' => true,
                'images' => [
                    'default' => 'Yem_nu_ngan_xanhduong_1.png',
                    'colors' => [
                        'Xanh dương' => ['Yem_nu_ngan_xanhduong_1.png', 'Yem_nu_ngan_xanhduong_2.jpg', 'Yem_nu_ngan_xanhduong_3.jpg']
                    ]
                ],
                'category_slug' => 'nu',
                'subcategory_slug' => 'vay',
                'colors' => ['Xanh dương'],
                'sizes' => ['S', 'M', 'L'],
                'tags' => ['new'],
                'track_inventory' => true,
                'inventory' => [
                    'Xanh dương-S' => 15, 'Xanh dương-M' => 15, 'Xanh dương-L' => 10
                ],
            ],

            // 7. Áo Thun Kẻ Sọc Cổ Hồng
            [
                'name' => 'Áo Polo Nữ Kẻ Sọc Cổ Hồng',
                'description' => 'Áo thun polo kẻ sọc ngang, cổ bẻ màu hồng tạo điểm nhấn.',
                'long_description' => "- Chất liệu: Thun cá sấu (Lacoste) mềm mại, co giãn 4 chiều.\n- Thiết kế: Kẻ sọc ngang classic phối cổ bẻ màu hồng nổi bật.\n- Phong cách: Preppy style (nữ sinh), trẻ trung và năng động.\n- Ứng dụng: Mặc đi học, đi làm thêm đều lịch sự và thoải mái.",
                'price' => 220000,
                'sale_price' => null,
                'is_sale' => false,
                'is_new_arrival' => true,
                'images' => [
                    'default' => 'ao_thun_nu_ke_soc_co_co_hong_1.png',
                    'colors' => [
                        'Hồng' => ['ao_thun_nu_ke_soc_co_co_hong_1.png', 'ao_thun_nu_ke_soc_co_co_hong_2.jpg', 'ao_thun_nu_ke_soc_co_co_hong_3.jpg', 'ao_thun_nu_ke_soc_co_co_hong_4.jpg']
                    ]
                ],
                'category_slug' => 'nu',
                'subcategory_slug' => 'ao-thun',
                'colors' => ['Hồng'],
                'sizes' => ['S', 'M', 'L'],
                'tags' => ['new'],
                'track_inventory' => true,
                'inventory' => [
                    'Hồng-S' => 20, 'Hồng-M' => 20, 'Hồng-L' => 20
                ],
            ],

            // 8. Váy Kiểu Trắng
            [
                'name' => 'Váy Tiệc Trắng Tiểu Thư',
                'description' => 'Váy trắng thiết kế kiểu cách, phù hợp đi tiệc nhẹ hoặc hẹn hò.',
                'long_description' => "- Chất liệu: Tơ oganza 2 lớp, lớp lót lụa mềm mại bên trong.\n- Thiết kế: Tay bồng, chiết eo nhẹ nhàng, tùng váy xòe tự nhiên.\n- Màu sắc: Trắng tinh khôi, mang lại vẻ đẹp thuần khiết.\n- Dịp sử dụng: Tiệc sinh nhật, kỷ niệm, đám cưới, chụp hình nàng thơ.",
                'price' => 550000,
                'sale_price' => 450000,
                'is_sale' => true,
                'is_new_arrival' => false,
                'images' => [
                    'default' => 'vay_kieu_trang_1.jpg',
                    'colors' => [
                        'Trắng' => ['vay_kieu_trang_1.jpg', 'vay_kieu_trang_2.jpg', 'vay_kieu_trang_3.jpg']
                    ]
                ],
                'category_slug' => 'nu',
                'subcategory_slug' => 'vay',
                'colors' => ['Trắng'],
                'sizes' => ['S', 'M', 'L'],
                'tags' => ['sale'],
                'track_inventory' => true,
                'inventory' => [
                    'Trắng-S' => 10, 'Trắng-M' => 15, 'Trắng-L' => 10
                ],
            ],

            // 9. Áo Thun Tay Dài Kẻ Sọc
            [
                'name' => 'Áo Thun Dài Tay Kẻ Sọc Hồng',
                'description' => 'Áo thun dài tay form rộng, họa tiết kẻ sọc trẻ trung.',
                'long_description' => "- Chất liệu: Thun cotton da cá mỏng, thích hợp tiết trời thu đông.\n- Thiết kế: Tay dài, form rộng (oversize), họa tiết kẻ sọc không bao giờ lỗi mốt.\n- Màu sắc: Phối màu Trắng - Hồng ngọt ngào.\n- Mix match: Quần short, quần jean dài hay chân váy xếp ly đều đẹp.",
                'price' => 240000,
                'sale_price' => null,
                'is_sale' => false,
                'is_new_arrival' => true,
                'images' => [
                    'default' => 'ao_thun_tay_dai_ke_soc_hong_hinh_1.jpg',
                    'colors' => [
                        'Hồng' => ['ao_thun_tay_dai_ke_soc_hong_hinh_1.jpg', 'ao_thun_tay_dai_ke_soc_hong_hinh_2.jpg', 'ao_thun_tay_dai_ke_soc_hong_hinh_3.jpg', 'ao_thun_tay_dai_ke_soc_hong_hinh_4.jpg']
                    ]
                ],
                'category_slug' => 'nu',
                'subcategory_slug' => 'ao-thun',
                'colors' => ['Hồng'],
                'sizes' => ['S', 'M', 'L'],
                'tags' => ['new'],
                'track_inventory' => true,
                'inventory' => [
                    'Hồng-S' => 15, 'Hồng-M' => 20, 'Hồng-L' => 15
                ],
            ],

            // 10. Áo Kiểu Bông Be
            [
                'name' => 'Áo Kiểu Hoa Nhí Vintage',
                'description' => 'Áo kiểu chất liệu voan nhẹ nhàng, họa tiết hoa nhí màu be trang nhã.',
                'long_description' => "- Chất liệu: Voan tơ cao cấp, nhẹ, bay bổng, không nhăn.\n- Họa tiết: Hoa nhí (floral) màu be vintage, cực kỳ tôn da.\n- Kiểu dáng: Cổ bèo, tay loe nhẹ, mang đậm phong cách cổ điển.\n- Phù hợp: Môi trường công sở, đi chơi nhẹ nhàng.",
                'price' => 290000,
                'sale_price' => null,
                'is_sale' => false,
                'is_new_arrival' => true,
                'images' => [
                    'default' => 'Ao_kieu_bong_benh_nu_trang_1.png',
                    'colors' => [
                        'Be' => ['Ao_kieu_bong_benh_nu_trang_1.png', 'Ao_kieu_bong_benh_nu_trang_2.jpg', 'Ao_kieu_bong_benh_nu_trang_3.jpg', 'Ao_kieu_bong_benh_nu_trang_4.jpg']
                    ]
                ],
                'category_slug' => 'nu',
                'subcategory_slug' => 'ao-kieu',
                'colors' => ['Be'],
                'sizes' => ['S', 'M', 'L'],
                'tags' => ['new'],
                'track_inventory' => true,
                'inventory' => [
                    'Be-S' => 20, 'Be-M' => 25, 'Be-L' => 20
                ],
            ],

            // 11. Áo Croptop Kẻ Sọc Xanh
            [
                'name' => 'Áo Croptop Polo Kẻ Xanh',
                'description' => 'Áo croptop dáng polo, kẻ sọc xanh năng động, khoe eo thon.',
                'long_description' => "- Chất liệu: Thun gân (rib) co giãn ôm sát body.\n- Thiết kế: Dáng croptop ngắn khoe eo, cổ polo thể thao.\n- Màu sắc: Kẻ sọc xanh dương tươi mát, bắt mắt.\n- Gợi ý phối đồ: Quần cạp cao là lựa chọn hoàn hảo để hack dáng.",
                'price' => 210000,
                'sale_price' => 180000,
                'is_sale' => true,
                'is_new_arrival' => false,
                'images' => [
                    'default' => 'ao_thun_croptop_ke_soc_xanhduong_1.jpg',
                    'colors' => [
                        'Xanh dương' => ['ao_thun_croptop_ke_soc_xanhduong_1.jpg', 'ao_thun_croptop_ke_soc_xanhduong_2.jpg']
                    ]
                ],
                'category_slug' => 'nu',
                'subcategory_slug' => 'ao-crop-top',
                'colors' => ['Xanh dương'],
                'sizes' => ['S', 'M'],
                'tags' => ['sale'],
                'track_inventory' => true,
                'inventory' => [
                    'Xanh dương-S' => 15, 'Xanh dương-M' => 15
                ],
            ],

            // 12. Áo Sơ Mi Nữ Trắng
            [
                'name' => 'Áo Sơ Mi Nữ Basic Oxford',
                'description' => 'Áo sơ mi trắng form rộng, item không thể thiếu cho đi học và đi làm.',
                'long_description' => "- Chất liệu: Vải Oxford đứng form, ít nhăn, độ bền cao.\n- Thiết kế: Form Basic rộng rãi (Relaxed fit), túi ngực trái.\n- Màu sắc: Trắng chuẩn (White), dễ dàng phối với mọi trang phục.\n- Ứng dụng: Mặc đi học, đi làm, khoác ngoài áo thun đều đẹp.",
                'price' => 260000,
                'sale_price' => null,
                'is_sale' => false,
                'is_new_arrival' => true,
                'images' => [
                    'default' => 'aosomi_nu_trang_1.png',
                    'colors' => [
                        'Trắng' => ['aosomi_nu_trang_1.png', 'aosomi_nu_trang_2.jpg', 'aosomi_nu_trang_3.jpg', 'aosomi_nu_trang_4.jpg']
                    ]
                ],
                'category_slug' => 'nu',
                'subcategory_slug' => 'ao-so-mi',
                'colors' => ['Trắng'],
                'sizes' => ['S', 'M', 'L'],
                'tags' => ['basic'],
                'track_inventory' => true,
                'inventory' => [
                    'Trắng-S' => 30, 'Trắng-M' => 40, 'Trắng-L' => 30
                ],
            ],

            // 13. Áo Thun Cổ Hình Nâu
            [
                'name' => 'Áo Thun Nâu In Hình Retro',
                'description' => 'Áo thun màu nâu in hình graphic retro độc đáo, phong cách đường phố.',
                'long_description' => "- Chất liệu: Cotton 100% wash mềm.\n- Màu sắc: Nâu tây (Brown) lạ mắt, tôn da trắng.\n- Họa tiết: In hình nghệ thuật phong cách Retro/Vintage.\n- Phong cách: Bụi bặm, cá tính, thích hợp cho các buổi dạo phố, cà phê.",
                'price' => 200000,
                'sale_price' => null,
                'is_sale' => false,
                'is_new_arrival' => true,
                'images' => [
                    'default' => 'ao_thun_nu_co_hinh_nau_1.jpg',
                    'colors' => [
                        'Nâu' => ['ao_thun_nu_co_hinh_nau_1.jpg', 'ao_thun_nu_co_hinh_nau_2.jpg']
                    ]
                ],
                'category_slug' => 'nu',
                'subcategory_slug' => 'ao-thun',
                'colors' => ['Nâu'],
                'sizes' => ['S', 'M', 'L'],
                'tags' => ['new'],
                'track_inventory' => true,
                'inventory' => [
                    'Nâu-S' => 15, 'Nâu-M' => 20, 'Nâu-L' => 15
                ],
            ],

            // 14. Áo Khoác Nữ Trắng Kaki
            [
                'name' => 'Áo Khoác Kaki Nữ Cream',
                'description' => 'Áo khoác chất liệu kaki nhẹ, màu kem trắng dễ phối, form lửng.',
                'long_description' => "- Chất liệu: Kaki thô mềm, một lớp thoáng mát.\n- Màu sắc: Màu kem (Cream/Off-white) nhẹ nhàng.\n- Thiết kế: Dáng lửng (Crop jacket), cổ bẻ, cúc cài to bản.\n- Phù hợp: Khoác ngoài váy hoa, áo dây, tạo layer đẹp mắt cho trang phục.",
                'price' => 380000,
                'sale_price' => null,
                'is_sale' => false,
                'is_new_arrival' => true,
                'images' => [
                    'default' => 'Ao_khoac_nu_trang_1.jpg',
                    'colors' => [
                        'Trắng' => ['Ao_khoac_nu_trang_1.jpg', 'Ao_khoac_nu_trang_2.jpg']
                    ]
                ],
                'category_slug' => 'nu',
                'subcategory_slug' => 'ao-khoac-ngoai',
                'colors' => ['Trắng'],
                'sizes' => ['S', 'M', 'L'],
                'tags' => ['new'],
                'track_inventory' => true,
                'inventory' => [
                    'Trắng-S' => 15, 'Trắng-M' => 15, 'Trắng-L' => 10
                ],
            ],

             // 15. Áo Khoác Jean Nữ (Khác với váy jean)
             [
                'name' => 'Áo Khoác Jean Nữ Form Rộng',
                'description' => 'Áo khoác denim cá tính, form rộng bụi bặm, item kinh điển.',
                'long_description' => "- Chất liệu: Jean cotton dày dặn, wash màu tự nhiên.\n- Thiết kế: Form Oversize rộng rãi, túi ngực lớn, phong cách boyfriend.\n- Màu sắc: Xanh Jean cổ điển (Blue Denim).\n- Độ bền: Càng mặc càng đẹp, không lỗi mốt theo thời gian.",
                'price' => 420000,
                'sale_price' => 380000,
                'is_sale' => true,
                'is_new_arrival' => false,
                'images' => [
                    'default' => 'Ao_khoac_jean_nu_1.jpg',
                    'colors' => [
                        'Xanh Jean' => ['Ao_khoac_jean_nu_1.jpg', 'Ao_khoac_jean_nu_2.jpg', 'Ao_khoac_jean_nu_3.jpg']
                    ]
                ],
                'category_slug' => 'nu',
                'subcategory_slug' => 'ao-khoac-jean',
                'colors' => ['Xanh Jean'],
                'sizes' => ['S', 'M', 'L'],
                'tags' => ['new'],
                'track_inventory' => true,
                'inventory' => [
                    'Xanh Jean-S' => 10, 'Xanh Jean-M' => 15, 'Xanh Jean-L' => 10
                ],
            ],

            // ==================== SẢN PHẨM NAM ====================
            
            // (Các sản phẩm nam sẽ được thêm sau)

        ];

        foreach ($productsToSeed as $productData) {
            Product::firstOrCreate(
                ['slug' => Str::slug($productData['name'])],
                [
                    'name' => $productData['name'],
                    'description' => $productData['description'],
                    'long_description' => $productData['long_description'] ?? null,
                    'price' => $productData['price'],
                    'sale_price' => $productData['sale_price'],
                    'is_sale' => $productData['is_sale'],
                    'is_new_arrival' => $productData['is_new_arrival'],
                    'images' => $productData['images'], 
                    'category_slug' => $productData['category_slug'],
                    'subcategory_slug' => $productData['subcategory_slug'],
                    'colors' => $productData['colors'], 
                    'sizes' => $productData['sizes'],
                    'tags' => $productData['tags'],
                    'track_inventory' => $productData['track_inventory'] ?? false,
                    'inventory' => $productData['inventory'] ?? null,
                    'is_visible' => true,
                ]
            );
        }
        
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        $this->command->info('✅ Đã seed ' . count($productsToSeed) . ' sản phẩm!');
    }
}