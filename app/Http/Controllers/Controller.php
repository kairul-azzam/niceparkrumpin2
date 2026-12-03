<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

abstract class Controller
{
    /**
     * Validasi jumlah item per halaman untuk pagination tabel admin.
     */
    protected function resolvePerPage(Request $request, int $default = 10): int
    {
        $perPage = (int) $request->query('per_page', $default);

        return in_array($perPage, [10, 25, 50], true) ? $perPage : $default;
    }
}
