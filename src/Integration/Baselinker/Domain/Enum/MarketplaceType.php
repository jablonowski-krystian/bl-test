<?php declare(strict_types=1);

namespace App\Integration\Baselinker\Domain\Enum;

enum MarketplaceType: string
{
    case ALLEGRO = 'allegro';
    case AMAZON = 'amazon';
}
