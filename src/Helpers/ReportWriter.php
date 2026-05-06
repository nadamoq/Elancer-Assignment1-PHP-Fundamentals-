<?php
declare(strict_types=1);
namespace App\Helpers;

class ReportWriter{

    public static function write(array $books, string $path): void {

        $file=  fopen($path,'w');
        if ($file === false) {
                print "not exist";
            }
        $books=Library::sortByPrice($books);

        foreach($books as $book){

            fputs($file,$book->summary().PHP_EOL);

        }

        fclose($file);

    }


}