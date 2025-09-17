<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Asset;
use App\Models\Investment;
use App\Models\Transaction;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        $admin = User::factory()->create([
            'name' => 'Administrator',
            'email' => 'admin@company.com',
            'role' => 'admin',
        ]);

        // Create other users with different roles
        $manager = User::factory()->create([
            'name' => 'Finance Manager',
            'email' => 'manager@company.com',
            'role' => 'manager',
        ]);

        $accountant = User::factory()->create([
            'name' => 'Chief Accountant',
            'email' => 'accountant@company.com',
            'role' => 'accountant',
        ]);

        // Create sample accounts
        $cashAccount = Account::factory()->asset()->create([
            'name' => 'Cash',
            'account_number' => '1001-0001',
            'balance' => 100000000, // 100M IDR
        ]);

        $bankAccount = Account::factory()->asset()->create([
            'name' => 'Bank BCA',
            'account_number' => '1001-0002', 
            'balance' => 500000000, // 500M IDR
        ]);

        $revenueAccount = Account::factory()->revenue()->create([
            'name' => 'Sales Revenue',
            'account_number' => '4001-0001',
            'balance' => 750000000, // 750M IDR
        ]);

        $expenseAccount = Account::factory()->expense()->create([
            'name' => 'Office Expense',
            'account_number' => '5001-0001',
            'balance' => 50000000, // 50M IDR
        ]);

        // Create sample transactions
        Transaction::factory()->income()->count(20)->create([
            'created_by' => $accountant->id,
            'debit_account_id' => $bankAccount->id,
            'credit_account_id' => $revenueAccount->id,
        ]);

        Transaction::factory()->expense()->count(15)->create([
            'created_by' => $accountant->id,
            'debit_account_id' => $expenseAccount->id,
            'credit_account_id' => $cashAccount->id,
        ]);

        // Create sample investments
        Investment::factory()->profitable()->count(5)->create([
            'managed_by' => $manager->id,
        ]);

        Investment::factory()->unprofitable()->count(2)->create([
            'managed_by' => $manager->id,
        ]);

        // Create sample assets (factory not created yet, so create directly)
        Asset::create([
            'name' => 'Office Building',
            'asset_code' => 'BLDG-001',
            'category' => 'building',
            'purchase_price' => 2000000000, // 2B IDR
            'purchase_date' => '2020-01-01',
            'useful_life_years' => 20,
            'depreciation_method' => 'straight_line',
            'accumulated_depreciation' => 400000000, // 400M IDR
            'current_value' => 1600000000, // 1.6B IDR
            'description' => 'Main office building',
            'location' => 'Jakarta',
            'status' => 'active',
        ]);

        Asset::create([
            'name' => 'Company Vehicles',
            'asset_code' => 'VHC-001',
            'category' => 'vehicle',
            'purchase_price' => 300000000, // 300M IDR
            'purchase_date' => '2022-06-01',
            'useful_life_years' => 5,
            'depreciation_method' => 'straight_line',
            'accumulated_depreciation' => 90000000, // 90M IDR
            'current_value' => 210000000, // 210M IDR
            'description' => 'Fleet of company cars',
            'location' => 'Jakarta',
            'status' => 'active',
        ]);
    }
}
