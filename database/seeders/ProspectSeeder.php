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
                'name' => 'Rajesh Kumar',
                'phone' => '+91 9876543210',
                'email' => 'rajesh.kumar@email.com',
                'message' => 'Interested in bulk purchase of brass pooja items for our temple. Please provide wholesale rates.',
                'created_at' => Carbon::now()->subDays(1),
                'updated_at' => Carbon::now()->subDays(1),
            ],
            [
                'name' => 'Priya Sharma',
                'phone' => '+91 9876543211',
                'email' => 'priya.sharma@gmail.com',
                'message' => 'Looking for copper water bottles for health benefits. Need information about purity and pricing.',
                'created_at' => Carbon::now()->subDays(2),
                'updated_at' => Carbon::now()->subDays(2),
            ],
            [
                'name' => 'Amit Patel',
                'phone' => '+91 9876543212',
                'email' => 'amit.patel@company.com',
                'message' => 'Require stainless steel cookware sets for corporate gifting. Looking for customization options.',
                'created_at' => Carbon::now()->subDays(3),
                'updated_at' => Carbon::now()->subDays(3),
            ],
            [
                'name' => 'Sunita Devi',
                'phone' => '+91 9876543213',
                'email' => 'sunita.devi@yahoo.com',
                'message' => 'Interested in complete pooja thali set for upcoming festival. Please share catalog.',
                'created_at' => Carbon::now()->subDays(4),
                'updated_at' => Carbon::now()->subDays(4),
            ],
            [
                'name' => 'Mohammad Ali',
                'phone' => '+91 9876543214',
                'email' => 'mohammad.ali@hotmail.com',
                'message' => 'Looking for premium gift sets for wedding favors. Need bulk pricing for 200+ units.',
                'created_at' => Carbon::now()->subDays(5),
                'updated_at' => Carbon::now()->subDays(5),
            ],
            [
                'name' => 'Meera Reddy',
                'phone' => '+91 9876543215',
                'email' => 'meera.reddy@outlook.com',
                'message' => 'Interested in cast iron cookware. Would like to know about seasoning and maintenance.',
                'created_at' => Carbon::now()->subDays(6),
                'updated_at' => Carbon::now()->subDays(6),
            ],
            [
                'name' => 'Vikram Singh',
                'phone' => '+91 9876543216',
                'email' => 'vikram.singh@email.com',
                'message' => 'Running a restaurant and need heavy-duty steel items. Please provide commercial grade options.',
                'created_at' => Carbon::now()->subDays(7),
                'updated_at' => Carbon::now()->subDays(7),
            ],
            [
                'name' => 'Kavita Joshi',
                'phone' => '+91 9876543217',
                'email' => 'kavita.joshi@gmail.com',
                'message' => 'Looking for decorative brass items for home interior. Interested in custom designs.',
                'created_at' => Carbon::now()->subDays(8),
                'updated_at' => Carbon::now()->subDays(8),
            ],
            [
                'name' => 'Ravi Gupta',
                'phone' => '+91 9876543218',
                'email' => 'ravi.gupta@company.in',
                'message' => 'Need incense burners and dhoop stands for our meditation center. Bulk order inquiry.',
                'created_at' => Carbon::now()->subDays(9),
                'updated_at' => Carbon::now()->subDays(9),
            ],
            [
                'name' => 'Anita Verma',
                'phone' => '+91 9876543219',
                'email' => 'anita.verma@yahoo.in',
                'message' => 'Interested in German silver items. Please provide details about quality and pricing.',
                'created_at' => Carbon::now()->subDays(10),
                'updated_at' => Carbon::now()->subDays(10),
            ],
            [
                'name' => 'Deepak Mishra',
                'phone' => '+91 9876543220',
                'email' => 'deepak.mishra@email.com',
                'message' => 'Looking for storage solutions for kitchen organization. Need various sizes and materials.',
                'created_at' => Carbon::now()->subDays(11),
                'updated_at' => Carbon::now()->subDays(11),
            ],
            [
                'name' => 'Sushma Agarwal',
                'phone' => '+91 9876543221',
                'email' => 'sushma.agarwal@gmail.com',
                'message' => 'Interested in traditional utensils for authentic cooking. Please share availability.',
                'created_at' => Carbon::now()->subDays(12),
                'updated_at' => Carbon::now()->subDays(12),
            ],
            [
                'name' => 'Harish Chandra',
                'phone' => '+91 9876543222',
                'email' => 'harish.chandra@hotmail.com',
                'message' => 'Need export quality metal products for international business. Looking for certifications.',
                'created_at' => Carbon::now()->subDays(13),
                'updated_at' => Carbon::now()->subDays(13),
            ],
            [
                'name' => 'Lakshmi Nair',
                'phone' => '+91 9876543223',
                'email' => 'lakshmi.nair@company.com',
                'message' => 'Interested in silver plated items for special occasions. Need premium quality products.',
                'created_at' => Carbon::now()->subDays(14),
                'updated_at' => Carbon::now()->subDays(14),
            ],
            [
                'name' => 'Suresh Yadav',
                'phone' => '+91 9876543224',
                'email' => 'suresh.yadav@outlook.com',
                'message' => 'Looking for metal handicrafts for retail business. Interested in wholesale partnership.',
                'created_at' => Carbon::now()->subDays(15),
                'updated_at' => Carbon::now()->subDays(15),
            ],
            [
                'name' => 'Rekha Sinha',
                'phone' => '+91 9876543225',
                'email' => null,
                'message' => 'Saw your products at exhibition. Interested in bulk order for festival season.',
                'created_at' => Carbon::now()->subHours(6),
                'updated_at' => Carbon::now()->subHours(6),
            ],
            [
                'name' => 'Kiran Jain',
                'phone' => '+91 9876543226',
                'email' => 'kiran.jain@email.com',
                'message' => 'Need customized corporate gifts with company logo. Please provide options and pricing.',
                'created_at' => Carbon::now()->subHours(12),
                'updated_at' => Carbon::now()->subHours(12),
            ],
            [
                'name' => 'Manoj Tiwari',
                'phone' => '+91 9876543227',
                'email' => 'manoj.tiwari@gmail.com',
                'message' => 'Interested in eco-friendly metal alternatives to plastic products. Please share catalog.',
                'created_at' => Carbon::now()->subHours(18),
                'updated_at' => Carbon::now()->subHours(18),
            ],
            [
                'name' => 'Geeta Saxena',
                'phone' => '+91 9876543228',
                'email' => null,
                'message' => 'Looking for antique finish brass items for home decoration. Need variety in designs.',
                'created_at' => Carbon::now()->subHours(3),
                'updated_at' => Carbon::now()->subHours(3),
            ],
            [
                'name' => 'Naveen Kumar',
                'phone' => '+91 9876543229',
                'email' => 'naveen.kumar@company.in',
                'message' => 'Require metal products for hotel industry. Looking for durable and easy maintenance items.',
                'created_at' => Carbon::now()->subMinutes(30),
                'updated_at' => Carbon::now()->subMinutes(30),
            ],
        ];

        foreach ($prospects as $prospect) {
            Prospect::create($prospect);
        }
    }
}