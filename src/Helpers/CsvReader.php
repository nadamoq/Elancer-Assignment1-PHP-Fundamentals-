<?php
declare(strict_types=1);
namespace App\Helpers;

use App\Models\Book;

class CsvReader {

    public static function load(string $path):array{
        $data=[];
        $file=fopen($path,'r');
        
        fgetcsv(stream:$file,escape:'0');
        
            while(($csv=fgetcsv(stream:$file,escape:'0')) !==false){
                $book=new Book((int) $csv[0],$csv[1],$csv[2],(float)$csv[3],(int)$csv[4]);
                $data[$csv[0]]=$book;
            }
       //$reader=file_get_contents($path,false,null,60);
        fclose($file);
        return $data;
    }
    
}