<?php

namespace App\Support;

use Illuminate\Pagination\Paginator;

final class ListPage
{
    public const SIZE = 50;

    public readonly int $current;

    public readonly int $last;

    public function __construct(int $total, string $parameter = 'page')
    {
        $this->last = max(1, (int) ceil($total / self::SIZE));
        $this->current = min(Paginator::resolveCurrentPage($parameter), $this->last);
    }
}
