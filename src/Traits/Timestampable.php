<?php
declare(strict_types=1);
namespace App\traits;

use DateTime;

Trait Timestampable{

    private string $createdAt;
    
    private function initTimestamps(): void {
        // $date =new DateTime();
        // $this->createdAt=$date->format('Y-m-d H:i:s');
        $this->createdAt =date('Y-m-d H:i:s');
    }
    public function getCreatedAt():string{
        return $this->createdAt;
    }



}