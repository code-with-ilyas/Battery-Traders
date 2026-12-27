<?php
namespace Database\Seeders;
use App\Models\Brand;
use App\Models\Category;
use App\Models\StockLocation;
use Illuminate\Database\Seeder;
class CatalogSeeder extends Seeder {
 public function run(): void {
  foreach (['Pronix','Osaka','Phoenix','Power Plus','AGS','Exide','Volta','Daewoo'] as $name) {
   Brand::firstOrCreate(['name'=>$name],['is_active'=>true]);
  }
  foreach (['Car Battery','UPS / Inverter Battery','Solar Battery','Motorcycle Battery','Truck / Commercial Battery','Generator Battery','Dry / Maintenance Free','Lithium Battery'] as $name) {
   Category::firstOrCreate(['name'=>$name],['is_active'=>true]);
  }
  foreach (['Main Shop','Godown'] as $name) {
   StockLocation::firstOrCreate(['name'=>$name],['is_active'=>true]);
  }
 }
}
