<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
     public static function getAll() {
        return [
            ["id" => 1, "nama" => "J.K. Rowling"],
            ["id" => 2, "nama" => "George Orwell"],
            ["id" => 3, "nama" => "Tere Liye"],
            ["id" => 4, "nama" => "Andrea Hirata"],
            ["id" => 5, "nama" => "Ernest Prakasa"]
        ];
    }
}
