<?php

declare(strict_types=1);

namespace App\Drivers;

use Illuminate\Support\Facades\DB;

class MySQLDriver implements IMySQLDriver
{
    public function findProduct(string $id): array
    {
        $row = DB::table('products')->where('id', $id)->first();

        return $row ? (array) $row : [];
    }
}
