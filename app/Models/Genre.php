<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    public static function getAll() {
        return [
            ["id" => 1, "nama" => "Fiksi"],
            ["id" => 2, "nama" => "Non-Fiksi"],
            ["id" => 3, "nama" => "Fantasi"],
            ["id" => 4, "nama" => "Romansa"],
            ["id" => 5, "nama" => "Misteri"]
        ];
    }
}
