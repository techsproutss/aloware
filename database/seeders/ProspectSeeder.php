<?php

namespace Database\Seeders;

use App\Models\Prospect;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ProspectSeeder extends Seeder
{
    public function run()
    {
        $prospects = [
            [
                'name' => 'Priya Sharma',
                'phone' => '+91 9876543210',
                'email' => 'priya.sharma@gmail.com',
                'message' => 'Interested in Aloware pressure cookers. Looking for 3L and 5L variants for my kitchen. Please share pricing details.',
                'created_at' => Carbon::now()->subDays(1),
                'updated_at' => Carbon::now()->subDays(1),
            ],
            [
                'name' => 'Rajesh Kumar',
                'phone' => '+91 9876543211',
                'email' => 'rajesh.kumar@email.com',
                'message' => 'Need bulk order of tri-ply cookware for my restaurant. Looking for kadhai, sauce pans, and tope sets.',
                'created_at' => Carbon::now()->subDays(2),
                'updated_at' => Carbon::now()->subDays(2),
            ],
            [
                'name' => 'Sunita Devi',
                'phone' => '+91 9876543212',
                'email' => 'sunita.devi@yahoo.com',
                'message' => 'Want to buy Aloware cookware set for my new kitchen. Interested in family set with complete range.',
                'created_at' => Carbon::now()->subDays(3),
                'updated_at' => Carbon::now()->subDays(3),
            ],
            [
                'name' => 'Amit Patel',
                'phone' => '+91 9876543213',
                'email' => 'amit.patel@company.com',
                'message' => 'Looking for premium quality fry pans and sauce pans. Need induction compatible cookware for modern kitchen.',
                'created_at' => Carbon::now()->subDays(4),
                'updated_at' => Carbon::now()->subDays(4),
            ],
            [
                'name' => 'Meera Reddy',
                'phone' => '+91 9876543214',
                'email' => 'meera.reddy@outlook.com',
                'message' => 'Interested in Contura pressure cooker. Need information about safety features and warranty details.',
                'created_at' => Carbon::now()->subDays(5),
                'updated_at' => Carbon::now()->subDays(5),
            ],
            [
                'name' => 'Vikram Singh',
                'phone' => '+91 9876543215',
                'email' => 'vikram.singh@email.com',
                'message' => 'Running a catering business. Need heavy-duty kadhai in different sizes for commercial cooking.',
                'created_at' => Carbon::now()->subDays(6),
                'updated_at' => Carbon::now()->subDays(6),
            ],
            [
                'name' => 'Kavita Joshi',
                'phone' => '+91 9876543216',
                'email' => 'kavita.joshi@gmail.com',
                'message' => 'Want to purchase starter cookware set. New to cooking, need guidance on product selection.',
                'created_at' => Carbon::now()->subDays(7),
                'updated_at' => Carbon::now()->subDays(7),
            ],
            [
                'name' => 'Ravi Gupta',
                'phone' => '+91 9876543217',
                'email' => 'ravi.gupta@company.in',
                'message' => 'Interested in tri-ply technology. Need detailed information about aluminum core benefits and heat distribution.',
                'created_at' => Carbon::now()->subDays(8),
                'updated_at' => Carbon::now()->subDays(8),
            ],
            [
                'name' => 'Anita Verma',
                'phone' => '+91 9876543218',
                'email' => 'anita.verma@yahoo.in',
                'message' => 'Looking for dishwasher safe cookware. Need complete tope set in different sizes for family use.',
                'created_at' => Carbon::now()->subDays(9),
                'updated_at' => Carbon::now()->subDays(9),
            ],
            [
                'name' => 'Deepak Mishra',
                'phone' => '+91 9876543219',
                'email' => 'deepak.mishra@email.com',
                'message' => 'Interested in premium quality pressure cookers. Need comparison between Classic and Contura models.',
                'created_at' => Carbon::now()->subDays(10),
                'updated_at' => Carbon::now()->subDays(10),
            ],
            [
                'name' => 'Sushma Agarwal',
                'phone' => '+91 9876543220',
                'email' => 'sushma.agarwal@gmail.com',
                'message' => 'Want to buy ergonomic cookware for elderly mother. Need easy-to-handle pans with comfortable grips.',
                'created_at' => Carbon::now()->subDays(11),
                'updated_at' => Carbon::now()->subDays(11),
            ],
            [
                'name' => 'Harish Chandra',
                'phone' => '+91 9876543221',
                'email' => 'harish.chandra@hotmail.com',
                'message' => 'Need professional grade cookware for hotel kitchen. Looking for banquet size kadhai and tope sets.',
                'created_at' => Carbon::now()->subDays(12),
                'updated_at' => Carbon::now()->subDays(12),
            ],
            [
                'name' => 'Lakshmi Nair',
                'phone' => '+91 9876543222',
                'email' => 'lakshmi.nair@company.com',
                'message' => 'Interested in energy-efficient cookware. Need products that work well on induction cooktop.',
                'created_at' => Carbon::now()->subDays(13),
                'updated_at' => Carbon::now()->subDays(13),
            ],
            [
                'name' => 'Suresh Yadav',
                'phone' => '+91 9876543223',
                'email' => 'suresh.yadav@outlook.com',
                'message' => 'Looking for durable cookware for daily use. Need products with long-lasting performance and warranty.',
                'created_at' => Carbon::now()->subDays(14),
                'updated_at' => Carbon::now()->subDays(14),
            ],
            [
                'name' => 'Rekha Sinha',
                'phone' => '+91 9876543224',
                'email' => null,
                'message' => 'Saw Aloware products online. Interested in rust-free and easy-to-clean cookware for modern kitchen.',
                'created_at' => Carbon::now()->subHours(6),
                'updated_at' => Carbon::now()->subHours(6),
            ],
            [
                'name' => 'Kiran Jain',
                'phone' => '+91 9876543225',
                'email' => 'kiran.jain@email.com',
                'message' => 'Need premium cookware for gifting. Looking for elegant designs with modern finishes.',
                'created_at' => Carbon::now()->subHours(12),
                'updated_at' => Carbon::now()->subHours(12),
            ],
            [
                'name' => 'Manoj Tiwari',
                'phone' => '+91 9876543226',
                'email' => 'manoj.tiwari@gmail.com',
                'message' => 'Interested in eco-friendly and safe cookware. Need products made from food-grade materials.',
                'created_at' => Carbon::now()->subHours(18),
                'updated_at' => Carbon::now()->subHours(18),
            ],
            [
                'name' => 'Geeta Saxena',
                'phone' => '+91 9876543227',
                'email' => null,
                'message' => 'Looking for stylish cookware with modern design. Need products that match contemporary kitchen aesthetics.',
                'created_at' => Carbon::now()->subHours(3),
                'updated_at' => Carbon::now()->subHours(3),
            ],
            [
                'name' => 'Naveen Kumar',
                'phone' => '+91 9876543228',
                'email' => 'naveen.kumar@company.in',
                'message' => 'Require heavy-bottom cookware for even heating. Interested in tri-ply construction products.',
                'created_at' => Carbon::now()->subMinutes(30),
                'updated_at' => Carbon::now()->subMinutes(30),
            ],
            [
                'name' => 'Shweta Malhotra',
                'phone' => '+91 9876543229',
                'email' => 'shweta.malhotra@gmail.com',
                'message' => 'New bride looking for complete cookware collection. Need guidance on essential items for new kitchen.',
                'created_at' => Carbon::now()->subMinutes(15),
                'updated_at' => Carbon::now()->subMinutes(15),
            ],
        ];

        foreach ($prospects as $prospect) {
            Prospect::create($prospect);
        }
    }
}