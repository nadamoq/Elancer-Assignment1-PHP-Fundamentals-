<?php
declare(strict_types=1);
require_once 'vendor/autoload.php';

use App\Helpers\CsvReader;
use App\Helpers\Library;
use App\Helpers\ReportWriter;
use App\Models\Book;
use App\Models\BookCollection;
use Carbon\Carbon;

$book= new Book(1,'book1','anna',2.3,20);
echo $book."<br>";
$carbon =new Carbon($book->getCreatedAt());

echo $carbon->diffForHumans()."<br>";
echo"<hr>";
echo'check &stock changes <br>';

echo '<br> stock before checkout :'.$book->stock;
$book->checkout();
echo ' <br>stock after checkout :'.$book->stock;
echo '<hr>';
$book1= new Book(2,'book2','nada',2.3,20);
$book2= new Book(3,'book3','ahmad',30.0,40);
$book3= new Book(4,'book4','mohammed',10.3,50);
$book4= new Book(5,'book5','urb',20.3,540);
$store1=new BookCollection();
$store1->add($book);
$store1->add($book1);
$store1->add($book2);

echo "<br>".$store1->count()."<br>";

echo "<pre>".$store1."</pre>";
$books=[$book1,$book2,$book3,$book4];

echo "<hr>";
echo "format title : ";
echo Library::formatTitle($book->title)."<br>";


echo"sort by price in desc order";

echo "<pre>";
print_r(Library::sortByPrice($books,'desc'));
echo "</pre>";

echo"<hr>";
echo"total value : ";
echo Library::totalValue($books)."<br>";
echo"<hr>";

 
echo"search by B00k4";
echo '<pre>';
echo print_r(Library::searchByKeyword($books,'book4'));
echo'</pre>';


echo "<hr>";
echo 'file handilling';
ReportWriter::write($books, 'data/final_report.txt');
echo "Report written.";

echo "<pre>";
echo "reader from file <br>";
print_r(CsvReader::load("data\books.csv"));
echo"</pre>";