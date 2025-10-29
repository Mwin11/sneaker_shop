<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $countries = array(
            
                array('code' => 'AG', 'name' => 'An Giang'),
                array('code' => 'BV', 'name' => 'Bà Rịa - Vũng Tàu'),
                array('code' => 'BL', 'name' => 'Bạc Liêu'),
                array('code' => 'BG', 'name' => 'Bắc Giang'),
                array('code' => 'BK', 'name' => 'Bắc Kạn'),
                array('code' => 'BN', 'name' => 'Bắc Ninh'),
                array('code' => 'BT', 'name' => 'Bến Tre'),
                array('code' => 'BD', 'name' => 'Bình Định'),
                array('code' => 'BH', 'name' => 'Bình Dương'),
                array('code' => 'BP', 'name' => 'Bình Phước'),
                array('code' => 'BU', 'name' => 'Bình Thuận'),
                array('code' => 'CM', 'name' => 'Cà Mau'),
                array('code' => 'CT', 'name' => 'Cần Thơ'),
                array('code' => 'CA', 'name' => 'Cao Bằng'),
                array('code' => 'DN', 'name' => 'Đà Nẵng'),
                array('code' => 'DL', 'name' => 'Đắk Lắk'),
                array('code' => 'DK', 'name' => 'Đắk Nông'),
                array('code' => 'DI', 'name' => 'Điện Biên'),
                array('code' => 'DB', 'name' => 'Đồng Bằng Sông Cửu Long'),
                array('code' => 'DL', 'name' => 'Đồng Nai'),
                array('code' => 'DT', 'name' => 'Đồng Tháp'),
                array('code' => 'GL', 'name' => 'Gia Lai'),
                array('code' => 'HCM', 'name' => 'Hồ Chí Minh'),
                array('code' => 'HG', 'name' => 'Hà Giang'),
                array('code' => 'HM', 'name' => 'Hà Nam'),
                array('code' => 'HN', 'name' => 'Hà Nội'),
                array('code' => 'HT', 'name' => 'Hà Tĩnh'),
                array('code' => 'HD', 'name' => 'Hải Dương'),
                array('code' => 'HP', 'name' => 'Hải Phòng'),
                array('code' => 'HG', 'name' => 'Hậu Giang'),
                array('code' => 'HB', 'name' => 'Hòa Bình'),
                array('code' => 'HY', 'name' => 'Hưng Yên'),
                array('code' => 'KH', 'name' => 'Khánh Hòa'),
                array('code' => 'KG', 'name' => 'Kiên Giang'),
                array('code' => 'KT', 'name' => 'Kon Tum'),
                array('code' => 'LC', 'name' => 'Lai Châu'),
                array('code' => 'LD', 'name' => 'Lâm Đồng'),
                array('code' => 'LS', 'name' => 'Lạng Sơn'),
                array('code' => 'LC', 'name' => 'Lào Cai'),
                array('code' => 'LA', 'name' => 'Long An'),
                array('code' => 'NB', 'name' => 'Nam Định'),
                array('code' => 'NA', 'name' => 'Nghệ An'),
                array('code' => 'NB', 'name' => 'Ninh Bình'),
                array('code' => 'NT', 'name' => 'Ninh Thuận'),
                array('code' => 'PT', 'name' => 'Phú Thọ'),
                array('code' => 'PY', 'name' => 'Phú Yên'),
                array('code' => 'QB', 'name' => 'Quảng Bình'),
                array('code' => 'QNam', 'name' => 'Quảng Nam'),
                array('code' => 'QN', 'name' => 'Quảng Ngãi'),
                array('code' => 'QN', 'name' => 'Quảng Ninh'),
                array('code' => 'QT', 'name' => 'Quảng Trị'),
                array('code' => 'ST', 'name' => 'Sóc Trăng'),
                array('code' => 'SL', 'name' => 'Sơn La'),
                array('code' => 'TN', 'name' => 'Tây Ninh'),
                array('code' => 'TB', 'name' => 'Thái Bình'),
                array('code' => 'TN', 'name' => 'Thái Nguyên'),
                array('code' => 'TH', 'name' => 'Thanh Hóa'),
                array('code' => 'TTH', 'name' => 'Thừa Thiên Huế'),
                array('code' => 'TG', 'name' => 'Tiền Giang'),
                array('code' => 'TV', 'name' => 'Trà Vinh'),
                array('code' => 'TQ', 'name' => 'Tuyên Quang'),
                array('code' => 'VL', 'name' => 'Vĩnh Long'),
                array('code' => 'VP', 'name' => 'Vĩnh Phúc'),
                array('code' => 'YB', 'name' => 'Yên Bái')
            
        );

        DB::table('countries') -> insert($countries);
    }
}
