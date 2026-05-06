<?php
declare(strict_types=1);
namespace App\Models;

use App\Contracts\Discountable;
use App\traits\Timestampable;
use Override;

class Book implements Discountable{

    use Timestampable;

    public function __construct(public readonly int $id, public string $title, public string $author, public float $price, public int $stock = 0)
    {
        $this->initTimestamps();
    }
    #[Override]
    public function applyDiscount(float $pct): float
    {
       return $this->price * (1 - $pct/100);
    }
    public function summary():string{

        return "[{$this->id}] {$this->title} by {$this->author} — \${$this->price} ({$this->stock} in stock)";
    }
    public function __toString()
    {
        return $this->summary();
    }

    public function isAvailable():bool{

        return $this->stock>0;
    }

    public function checkout(): void {

        if($this->isAvailable()){
            $this->stock=$this->stock-1;
        }else{
            Throw new \RuntimeException('Out of stock');
        }
    }
}