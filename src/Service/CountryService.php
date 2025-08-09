<?php

declare(strict_types=1);

namespace App\Service;

use App\Util\CountryList;

class CountryService
{
    /**
     * Retourne la liste des pays sous forme d’un tableau associatif
     *
     * @return array<int, array{name:string, code:string}>
     */
    public function getAllCountries(): array
    {
        return CountryList::LIST;
    }
}
