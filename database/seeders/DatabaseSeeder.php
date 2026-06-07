<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder; use App\Models\Company;
class DatabaseSeeder extends Seeder { public function run(){ Company::firstOrCreate(['company_name'=>'TNG']); } }
