<?php

namespace Database\Seeders;

use App\Models\Adjustment;
use App\Models\Asset;
use App\Models\AssetAssignment;
use App\Models\AssetDispose;
use App\Models\AssetIncoming;
use App\Models\AssetService;
use App\Models\AssetTag;
use App\Models\AssetType;
use App\Models\ReceiptAsset;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

use App\Models\User;
use App\Models\Workplace;

class AllSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin',
                'email' => 'admin@mail.com',
                'password' => Hash::make('password'),
                'phone_number' => '081111111111',
                'role' => 'admin',
                'status' => 'active',
            ],
            [
                'name' => 'PIC User',
                'email' => 'pic@mail.com',
                'password' => Hash::make('password'),
                'phone_number' => '082222222222',
                'role' => 'pic',
                'status' => 'active',
            ],
            [
                'name' => 'Staff User 1',
                'email' => 'staff1@mail.com',
                'password' => Hash::make('password'),
                'phone_number' => '083333333333',
                'role' => 'staff',
                'status' => 'active',
            ],
            [
                'name' => 'Staff User 2',
                'email' => 'staff2@mail.com',
                'password' => Hash::make('password'),
                'phone_number' => '083333333333',
                'role' => 'staff',
                'status' => 'active',
            ],
            [
                'name' => 'Staff User 3',
                'email' => 'staff3@mail.com',
                'password' => Hash::make('password'),
                'phone_number' => '083333333333',
                'role' => 'staff',
                'status' => 'active',
            ],
            [
                'name' => 'Guest User',
                'email' => 'guest@mail.com',
                'password' => Hash::make('password'),
                'phone_number' => '084444444444',
                'role' => 'guest',
                'status' => 'active',
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }

        $types = [
            [
                'name' => 'Laptop',
                'description' => 'Laptop Asset',
                'active' => true
            ],
            [
                'name' => 'Printer',
                'description' => 'Printer Asset',
                'active' => true
            ],
            [
                'name' => 'Monitor',
                'description' => 'Monitor Asset',
                'active' => true
            ],
            [
                'name' => 'Keyboard',
                'description' => 'Keyboard Asset',
                'active' => true
            ],
            [
                'name' => 'Mouse',
                'description' => 'Mouse Asset',
                'active' => true
            ]
        ];

        foreach ($types as $type){
            AssetType::create($type);
        }

        $assets = [
        [
        'name'=>'Laptop Dell Latitude 5420',
        'code_asset'=>'AST-0001',
        'brand'=>'Dell',
        'type_id'=>1,
        'created_by'=>1,
        'description'=>'Office Laptop',
        'active'=>true
        ],

        [
        'name'=>'HP LaserJet M404',
        'code_asset'=>'AST-0002',
        'brand'=>'HP',
        'type_id'=>2,
        'created_by'=>1,
        'description'=>'Printer',
        'active'=>true
        ],

        [
        'name'=>'Monitor LG 24"',
        'code_asset'=>'AST-0003',
        'brand'=>'LG',
        'type_id'=>3,
        'created_by'=>1,
        'description'=>'Monitor',
        'active'=>true
        ],

        [
        'name'=>'Keyboard Logitech',
        'code_asset'=>'AST-0004',
        'brand'=>'Logitech',
        'type_id'=>4,
        'created_by'=>1,
        'description'=>'Keyboard',
        'active'=>true
        ],

        [
        'name'=>'Mouse Logitech',
        'code_asset'=>'AST-0005',
        'brand'=>'Logitech',
        'type_id'=>5,
        'created_by'=>1,
        'description'=>'Mouse',
        'active'=>true
        ]

        ];

        foreach($assets as $asset){
            Asset::create($asset);
        }

        for($i=1;$i<=5;$i++){

            AssetIncoming::create([

                'name'=>'IN-'.str_pad($i,4,'0',STR_PAD_LEFT),

                'vendor'=>'PT Sumber Teknologi Indonesia',

                'note'=>'Initial Stock',

                'asset_id'=>$i,

                'qty'=>10,

                'created_by'=>1,

                'confirm_by'=>2,

                'confirmed_at'=>Carbon::now()->subMonths(10),

                'cost'=>rand(5000000,12000000),

                'status'=>'done',

                'active'=>true

            ]);

        }

        for($i=1;$i<=5;$i++){

            ReceiptAsset::create([

                'name'=>'RCV-'.str_pad($i,4,'0',STR_PAD_LEFT),

                'incoming_id'=>$i,

                'asset_id'=>$i,

                'qty'=>10,

                'receive_by'=>2,

                'receive_date'=>Carbon::now()->subMonths(rand(3,8)),

                'receive_doc'=>'receipt.pdf',

                'status'=>'done'

            ]);

        }

        $running=1;

        for($asset=1;$asset<=5;$asset++){

            for($qty=1;$qty<=10;$qty++){

                AssetTag::create([

                    'name'=>'IA-'.str_pad($running,6,'0',STR_PAD_LEFT),

                    'asset_id'=>$asset,

                    'incoming_source'=>$asset,

                    'status'=>'available',

                    'purchase_date'=>Carbon::now()->subYears(rand(1,8)),

                    'service_count'=>rand(0,5),

                    'assign_count'=>rand(0,40),

                    'decision_score'=>0,

                    'recommendation'=>'layak',

                    'evaluation_date'=>now(),

                    'active'=>true

                ]);

                $running++;

            }

        }

        $workplaces = [

        [
        'name'=>'Head Office',
        'description'=>'Kantor Pusat',
        'active'=>true
        ],

        [
        'name'=>'Warehouse',
        'description'=>'Gudang',
        'active'=>true
        ],

        [
        'name'=>'IT Room',
        'description'=>'Ruang IT',
        'active'=>true
        ],

        [
        'name'=>'Meeting Room',
        'description'=>'Meeting Room',
        'active'=>true
        ],

        [
        'name'=>'Branch Office',
        'description'=>'Cabang',
        'active'=>true
        ]

        ];

        foreach($workplaces as $workplace){

            Workplace::create($workplace);

        }

        foreach(range(1,5) as $workplace){

            foreach([1,2] as $user){

                DB::table('workplace_user')->insert([

                    'workplace_id'=>$workplace,

                    'user_id'=>$user,

                    'created_at'=>now(),

                    'updated_at'=>now()

                ]);

            }

        }

        for($i=1;$i<=20;$i++){

            AssetAssignment::create([

                'name'=>'ASN-'.str_pad($i,4,'0',STR_PAD_LEFT),

                'workplace_id'=>rand(1,5),

                'assigned_date'=>Carbon::now()->subDays(rand(20,300)),

                'returned_date'=>rand(0,1)
                    ? Carbon::now()->subDays(rand(1,20))
                    : null,

                'status'=>rand(0,1)
                    ? 'assign'
                    : 'return',

                'active'=>true

            ]);

        }

        $tag=1;

        for($assign=1;$assign<=20;$assign++){

            for($i=1;$i<=2;$i++){

                DB::table('asset_assignment_tag')->insert([

                    'asset_tag_id'=>$tag,

                    'assignment_id'=>$assign,

                    'created_at'=>now(),

                    'updated_at'=>now()

                ]);

                AssetTag::where('id',$tag)->update([

                    'assign_count'=>rand(1,30),

                    'last_assigned_date'=>Carbon::now()->subDays(rand(1,50)),

                    'last_return_date'=>Carbon::now()->subDays(rand(0,20)),

                    'status'=>'available'

                ]);

                $tag++;

            }

        }

        for($i=1;$i<=8;$i++){

            Adjustment::create([

                'name'=>'ADJ-'.str_pad($i,4,'0',STR_PAD_LEFT),

                'type'=>rand(0,1)
                    ? 'in'
                    : 'out',

                'status'=>'done',

                'reason'=>'Stock Adjustment',

                'reason_cancel'=>null,

                'asset_id'=>rand(1,5),

                'qty'=>rand(1,3),

                'created_by'=>1,

                'confirm_by'=>2,

                'confirmed_at'=>Carbon::now()->subDays(rand(20,200)),

                'cost'=>rand(100000,1000000),

                'active'=>true

            ]);

        }

        $serviceTag=[

        3,5,7,9,12,15,17,20,22,25,
        27,30,32,34,36,40,46,47,48

        ];

        $no=1;

        foreach($serviceTag as $tag){

            $status='done_service';

            if(in_array($tag,[46,47,48])){

                $status='in_service';

            }

            AssetService::create([

                'name'=>'SRV-'.str_pad($no,4,'0',STR_PAD_LEFT),

                'asset_tag_id'=>$tag,

                'reason'=>'Routine Maintenance',

                'condition_asset'=>'service/default.jpg',

                'status'=>$status,

                'service_date'=>Carbon::now()->subDays(rand(10,250)),

                'end_service_date'=>$status=='done_service'
                    ? Carbon::now()->subDays(rand(1,5))
                    : null,

                'request_by'=>3,

                'approved_by'=>2,

                'cost_service'=>rand(300000,3500000),

                'active'=>true

            ]);

            $no++;

        }

        foreach(AssetTag::all() as $tag){

            $count=AssetService::where('asset_tag_id',$tag->id)

                ->where('status','done_service')

                ->count();

            $tag->update([

                'service_count'=>$count,

                'last_service_date'=>AssetService::where('asset_tag_id',$tag->id)

                    ->where('status','done_service')

                    ->max('end_service_date')

            ]);

        }

        $disposeTag=[49,50];

        $no=1;

        foreach($disposeTag as $tag){

            AssetDispose::create([

                'name'=>'DSP-'.str_pad($no,4,'0',STR_PAD_LEFT),

                'asset_tag_id'=>$tag,

                'reason'=>'Asset Rusak Berat',

                'condition_asset'=>'dispose/default.jpg',

                'status'=>'done',

                'dispose_date'=>Carbon::now()->subDays(rand(5,20)),

                'dispose_by'=>2,

                'request_by'=>3,

                'approved_by'=>2,

                'active'=>true

            ]);

            $no++;

        }

        foreach(AssetTag::all() as $tag){

            $umur=Carbon::parse($tag->purchase_date)->diffInYears(now());

            // Umur
            if($umur<=1){
                $age=100;
            }elseif($umur<=3){
                $age=80;
            }elseif($umur<=5){
                $age=60;
            }elseif($umur<=7){
                $age=40;
            }else{
                $age=20;
            }

            // Service

            if($tag->service_count==0){

                $service=100;

            }elseif($tag->service_count==1){

                $service=80;

            }elseif($tag->service_count==2){

                $service=60;

            }elseif($tag->service_count==3){

                $service=40;

            }else{

                $service=20;

            }

            // Assign

            if($tag->assign_count<=5){

                $assign=100;

            }elseif($tag->assign_count<=15){

                $assign=80;

            }elseif($tag->assign_count<=30){

                $assign=60;

            }elseif($tag->assign_count<=50){

                $assign=40;

            }else{

                $assign=20;

            }

            $cost=AssetService::where('asset_tag_id',$tag->id)

                ->sum('cost_service');

            if($cost<500000){

                $costScore=100;

            }elseif($cost<1000000){

                $costScore=80;

            }elseif($cost<3000000){

                $costScore=60;

            }elseif($cost<5000000){

                $costScore=40;

            }else{

                $costScore=20;

            }

            $score=

                ($age*0.30)+

                ($service*0.30)+

                ($assign*0.20)+

                ($costScore*0.20);

            if($score>=85){

                $recommendation='sangat_layak';

            }elseif($score>=70){

                $recommendation='layak';

            }elseif($score>=40){

                $recommendation='butuh_penggantian';

            }else{

                $recommendation='dispose';

            }

            $tag->update([

                'decision_score'=>$score,

                'recommendation'=>$recommendation,

                'evaluation_date'=>now()

            ]);

        }
    }
}
