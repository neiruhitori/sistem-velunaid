<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\GameMaster;

class GameMasterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $games = [
            [
                'name' => 'Mobile Legends',
                'slug' => 'mobile-legends',
                'icon' => 'https://cdn1.codashop.com/S/content/common/images/denom-logo/MLBB.png',
                'transaction_type' => 'user_id_server',
                'description' => 'Top up diamond Mobile Legends dengan cepat dan aman',
                'is_active' => true,
                'order' => 1
            ],
            [
                'name' => 'Free Fire',
                'slug' => 'free-fire',
                'icon' => 'https://cdn1.codashop.com/S/content/common/images/denom-logo/FF.png',
                'transaction_type' => 'user_id',
                'description' => 'Top up diamond Free Fire murah dan cepat',
                'is_active' => true,
                'order' => 2
            ],
            [
                'name' => 'PUBG Mobile',
                'slug' => 'pubg-mobile',
                'icon' => 'https://cdn1.codashop.com/S/content/common/images/denom-logo/PUBGM.png',
                'transaction_type' => 'user_id',
                'description' => 'Top up UC PUBG Mobile instant 24/7',
                'is_active' => true,
                'order' => 3
            ],
            [
                'name' => 'Genshin Impact',
                'slug' => 'genshin-impact',
                'icon' => 'https://cdn1.codashop.com/S/content/common/images/denom-logo/GENSHIN.png',
                'transaction_type' => 'user_id_server',
                'description' => 'Top up Genesis Crystal Genshin Impact',
                'is_active' => true,
                'order' => 4
            ],
            [
                'name' => 'Valorant',
                'slug' => 'valorant',
                'icon' => 'https://cdn1.codashop.com/S/content/common/images/denom-logo/VALORANT.png',
                'transaction_type' => 'username',
                'description' => 'Top up Valorant Points VP',
                'is_active' => true,
                'order' => 5
            ],
            [
                'name' => 'Honor of Kings',
                'slug' => 'honor-of-kings',
                'icon' => 'https://cdn1.codashop.com/S/content/common/images/denom-logo/HOK.png',
                'transaction_type' => 'user_id',
                'description' => 'Top up Token Honor of Kings',
                'is_active' => true,
                'order' => 6
            ],
            [
                'name' => 'Arena of Valor',
                'slug' => 'arena-of-valor',
                'icon' => 'https://cdn1.codashop.com/S/content/common/images/denom-logo/AOV.png',
                'transaction_type' => 'user_id',
                'description' => 'Top up voucher Arena of Valor',
                'is_active' => true,
                'order' => 7
            ],
            [
                'name' => 'Call of Duty Mobile',
                'slug' => 'call-of-duty-mobile',
                'icon' => 'https://cdn1.codashop.com/S/content/common/images/denom-logo/CODM.png',
                'transaction_type' => 'user_id',
                'description' => 'Top up CP Call of Duty Mobile',
                'is_active' => true,
                'order' => 8
            ],
            [
                'name' => 'Ragnarok M: Eternal Love',
                'slug' => 'ragnarok-m-eternal-love',
                'icon' => 'https://cdn1.codashop.com/S/content/common/images/denom-logo/ROMEL.png',
                'transaction_type' => 'user_id_server',
                'description' => 'Top up Big Cat Coin Ragnarok M',
                'is_active' => true,
                'order' => 9
            ],
            [
                'name' => 'League of Legends: Wild Rift',
                'slug' => 'lol-wild-rift',
                'icon' => 'https://cdn1.codashop.com/S/content/common/images/denom-logo/WILDRIFT.png',
                'transaction_type' => 'username',
                'description' => 'Top up Wild Cores LOL Wild Rift',
                'is_active' => true,
                'order' => 10
            ],
            [
                'name' => 'Honkai: Star Rail',
                'slug' => 'honkai-star-rail',
                'icon' => 'https://cdn1.codashop.com/S/content/common/images/denom-logo/HSR.png',
                'transaction_type' => 'user_id_server',
                'description' => 'Top up Oneiric Shard Honkai Star Rail',
                'is_active' => true,
                'order' => 11
            ],
            [
                'name' => 'Clash of Clans',
                'slug' => 'clash-of-clans',
                'icon' => 'https://cdn1.codashop.com/S/content/common/images/denom-logo/COC.png',
                'transaction_type' => 'username',
                'description' => 'Top up Gems Clash of Clans',
                'is_active' => true,
                'order' => 12
            ],
            [
                'name' => 'Roblox',
                'slug' => 'roblox',
                'icon' => 'https://yt3.googleusercontent.com/xTxr7gmbkxiPKjrmN5ut0Kn8UcHpkkgyTv-_EeDPphcQusrWyKfSZw13EKCYXQyYdeoC3ON1zQ=s900-c-k-c0x00ffffff-no-rj',
                'transaction_type' => 'username',
                'description' => 'Top up Robux Roblox',
                'is_active' => true,
                'order' => 13
            ],
        ];

        foreach ($games as $game) {
            GameMaster::create($game);
        }
    }
}
