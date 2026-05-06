<?php
declare(strict_types=1);
namespace App\Helpers;

use App\Models\Book;

class Library{
    
    public static function formatTitle(string $title):string{

        $replaced=preg_replace("'/\s+/'"," ",$title);

        return ucwords(trim($replaced));
    }
    public static  function filterByAuthor(array $books, string $author): array{

        $result= array_filter($books,function($book)use($author){

            return strtolower($author)==strtolower($book->author);
        });
        return array_values($result);
    }
    public static function sortByPrice(array $books, string $dir='asc'): array{
        
        usort(
            $books,
            function ($book1,$book2) use ($dir){
             return   ($dir !== 'desc')?($book1->price<=>$book2->price):($book2->price<=>$book1->price);
            });

        return $books;
    }
    public static function totalValue(array $books): float{

        return array_reduce($books,function($carry,Book $book){return $carry+ ($book->price * $book->stock);});
    }
    public static function searchByKeyword(array $books, string $kw): array{
        //Return books where $kw appears in title OR author (case-insensitive).

        $result=array_filter($books,function($book)use ($kw){

           return str_contains(strtolower($book->title),strtolower($kw))||str_contains(strtolower($book->author),strtolower($kw));
        });
        return array_values($result);

        //   $result=array_filter($books,function($book)use ($kw){
        //    return stripos($book->title,$kw)||stripos($book->author,$kw);
        // });
    }

}