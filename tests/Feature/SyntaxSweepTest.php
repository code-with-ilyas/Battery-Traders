<?php
namespace Tests\Feature;
use Illuminate\Support\Facades\Blade;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Tests\TestCase;
class SyntaxSweepTest extends TestCase {
 public function test_every_blade_view_compiles_to_valid_php(): void {
  $errors=[];
  $files=new RecursiveIteratorIterator(new RecursiveDirectoryIterator(resource_path('views')));
  foreach($files as $file){
   if(!$file->isFile() || !str_ends_with($file->getFilename(),'.blade.php')) continue;
   try{
    $compiled=Blade::compileString(file_get_contents($file->getPathname()));
    token_get_all($compiled,TOKEN_PARSE);
   }catch(\Throwable $e){
    $errors[]=$file->getPathname().': '.$e->getMessage();
   }
  }
  $this->assertSame([],$errors,implode("\n",$errors));
 }
 public function test_every_php_file_parses_without_syntax_error(): void {
  $errors=[];
  foreach(['app','routes','database','config','bootstrap'] as $dir){
   $files=new RecursiveIteratorIterator(new RecursiveDirectoryIterator(base_path($dir)));
   foreach($files as $file){
    if(!$file->isFile() || $file->getExtension()!=='php' || str_ends_with($file->getFilename(),'.blade.php')) continue;
    try{
     token_get_all(file_get_contents($file->getPathname()),TOKEN_PARSE);
    }catch(\Throwable $e){
     $errors[]=$file->getPathname().': '.$e->getMessage();
    }
   }
  }
  $this->assertSame([],$errors,implode("\n",$errors));
 }
}
