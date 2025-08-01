<?php
// database/seeders/PageMetaSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PageMetaSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'page_name'         => '/',
                'meta_title'        => 'Home - We Buy Diabetic Supplies',
                'meta_description'  => 'Welcome to We Buy Diabetic Supplies, your source for diabetes supplies and support.',
                'meta_tags'         => 'home, We Buy Diabetic Supplies, diabetes supplies',
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
            [
                'page_name'         => 'checkout',
                'meta_title'        => 'Checkout - We Buy Diabetic Supplies',
                'meta_description'  => 'Complete your purchase with ease at We Buy Diabetic Supplies.',
                'meta_tags'         => 'checkout, payment, We Buy Diabetic Supplies',
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
            [
                'page_name'         => 'about',
                'meta_title'        => 'About Us - We Buy Diabetic Supplies',
                'meta_description'  => 'Learn more about We Buy Diabetic Supplies and our mission.',
                'meta_tags'         => 'about, company, We Buy Diabetic Supplies',
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
            [
                'page_name'         => 'faq',
                'meta_title'        => 'FAQs - We Buy Diabetic Supplies',
                'meta_description'  => 'Find answers to frequently asked questions about We Buy Diabetic Supplies.',
                'meta_tags'         => 'faq, questions, diabetes',
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
            [
                'page_name'         => 'terms',
                'meta_title'        => 'Terms & Conditions - We Buy Diabetic Supplies',
                'meta_description'  => 'Read our terms and conditions for using We Buy Diabetic Supplies.',
                'meta_tags'         => 'terms, conditions, We Buy Diabetic Supplies',
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
        ];

        DB::table('page_metadata')->insert($data);
    }
}
