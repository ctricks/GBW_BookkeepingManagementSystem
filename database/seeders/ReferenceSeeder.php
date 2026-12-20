<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Reference;
use Illuminate\Support\Facades\DB;

class ReferenceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //NormalType
        Reference::create(['Class' => 'ChartOfAccounts','Module' => 'NormalType','Description' => 'Debit']);
        Reference::create(['Class' => 'ChartOfAccounts','Module' => 'NormalType','Description' => 'Credit']);
        //ChartOfAccounts - Category
        Reference::create(['Class' => 'ChartOfAccounts_Category','Module' => 'Asset','Description' => '1000']);
        Reference::create(['Class' => 'ChartOfAccounts_Category','Module' => 'Liabilities','Description' => '2000']);
        Reference::create(['Class' => 'ChartOfAccounts_Category','Module' => 'Equity','Description' => '3000']);
        Reference::create(['Class' => 'ChartOfAccounts_Category','Module' => 'Income','Description' => '4000']);
        Reference::create(['Class' => 'ChartOfAccounts_Category','Module' => 'Cost of Sales','Description' => '5000']);
        Reference::create(['Class' => 'ChartOfAccounts_Category','Module' => 'Expenses','Description' => '6000']);
    }
}
