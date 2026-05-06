<?php
declare(strict_types=1);
namespace App\Models;

class BookCollection{

    private array $books = [];
        
    public function add(Book $book): void{
        array_push($this->books,$book);
       // $this->books[$book->id]=$book;
    }
    public function findById(int $id):?Book{
      //  return $this->books[$id];
            foreach($this->books as $book){
              if($book->id===$id){
                return $book;
              }else{
                return null;
              }
            
            }
            return null;
    }
    public function count (){

        return \count($this->books);
    }
    public function __toString(){

        $result= array_map( function(Book $book){ return $book->summary();} , $this->books);
        return implode("\n",$result);
    }
}