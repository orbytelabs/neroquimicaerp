<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;


class TaxSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        $currentTimestamp = DB::raw("CURRENT_TIMESTAMP");

        $taxes = [
            [
                "tax_icms_state"    => "AC",
                "tax_icms_aliquot"  => 17,
                "created_at"        =>   $currentTimestamp,
                
            ],
            [
                "tax_icms_state"   => "AL",
                "tax_icms_aliquot" => 18,
                "created_at"       =>   $currentTimestamp,
                
            ],
            [
                "tax_icms_state"    => "AP",
                "tax_icms_aliquot"  => 18,
                "created_at"        =>   $currentTimestamp,
                
            ],
            [
                "tax_icms_state"    => "AM",
                "tax_icms_aliquot"  => 18,
                "created_at"        =>   $currentTimestamp,
                
            ],
            [
                "tax_icms_state"    => "BA",
                "tax_icms_aliquot"  => 18,
                "created_at"        =>   $currentTimestamp,
                
            ],
            [
                "tax_icms_state"    => "CE",
                "tax_icms_aliquot"  => 18,
                "created_at"        =>   $currentTimestamp,
                
            ],
            [
                "tax_icms_state"    => "DF",
                "tax_icms_aliquot"  => 18,
                "created_at"        =>   $currentTimestamp,
                
            ],
            [
                "tax_icms_state"    => "ES",
                "tax_icms_aliquot"  => 17,
                "created_at"        =>   $currentTimestamp,
                
            ],
            [
                "tax_icms_state"    => "GO",
                "tax_icms_aliquot"  => 17,
                "created_at"        =>   $currentTimestamp,
                
            ],
            [
                "tax_icms_state"    => "MA",
                "tax_icms_aliquot"  => 18,
                "created_at"        =>   $currentTimestamp,
                
            ],
            [
                "tax_icms_state"    => "MT",
                "tax_icms_aliquot"  => 17,
                "created_at"        =>   $currentTimestamp,
                
            ],
            [
                "tax_icms_state"    => "MS",
                "tax_icms_aliquot"  => 17,
                "created_at"        =>   $currentTimestamp,
                
            ],
            [
                "tax_icms_state"    => "MG",
                "tax_icms_aliquot"  => 18,
                "created_at"        =>   $currentTimestamp,
                
            ],
            [
                "tax_icms_state"    => "PA",
                "tax_icms_aliquot"  => 17,
                "created_at"        =>   $currentTimestamp,
                
            ],
            [
                "tax_icms_state"    => "PB",
                "tax_icms_aliquot"  => 18,
                "created_at"        =>   $currentTimestamp,
                
            ],
            [
                "tax_icms_state"    => "PR",
                "tax_icms_aliquot"  => 18,
                "created_at"        =>   $currentTimestamp,
                
            ],
            [
                "tax_icms_state"    => "PE",
                "tax_icms_aliquot"  => 18,
                "created_at"        =>   $currentTimestamp,
                
            ],
            [
                "tax_icms_state"    => "PI",
                "tax_icms_aliquot"  => 18,
                "created_at"        =>   $currentTimestamp,
                
            ],
            [
                "tax_icms_state"    => "RJ",
                "tax_icms_aliquot"  => 18,
                "created_at"        =>   $currentTimestamp,
                
            ],
            [
                "tax_icms_state"    => "RN",
                "tax_icms_aliquot"  => 18,
                "created_at"        =>   $currentTimestamp,
                
            ],
            [
                "tax_icms_state"    => "RS",
                "tax_icms_aliquot"  => 20,
                "created_at"        =>   $currentTimestamp,
                
            ],
            [
                "tax_icms_state"    => "RO",
                "tax_icms_aliquot"  => 17.5,
                "created_at"        =>   $currentTimestamp,
                
            ],
            [
                "tax_icms_state"    => "RR",
                "tax_icms_aliquot"  => 17,
                "created_at"        =>   $currentTimestamp,
                
            ],
            [
                "tax_icms_state"    => "SC",
                "tax_icms_aliquot"  => 17,
                "created_at"        =>   $currentTimestamp,
                
            ],
            [
                "tax_icms_state"    => "SP",
                "tax_icms_aliquot"  => 18,
                "created_at"        =>   $currentTimestamp,
                
            ],
            [
                "tax_icms_state"    => "SE",
                "tax_icms_aliquot"  => 18,
                "created_at"        =>   $currentTimestamp,
                
            ],
            [
                "tax_icms_state"    => "TO",
                "tax_icms_aliquot"  => 18,
                "created_at"        =>   $currentTimestamp,
                
            ]
        ];

        DB::table("sys_tax_icms")->insert($taxes);
    }
}