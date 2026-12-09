<?php

namespace App\Repositories;

use App\Models\Country;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class CountryRepository
{
    public function paginate(): LengthAwarePaginator
    {
        return Country::query()
            ->orderBy('name')
            ->paginate(10);
    }

    public function all(): Collection
    {
        return Country::query()
            ->orderBy('name')
            ->get();
    }

    public function create(array $data): Country
    {
        return Country::create($data);
    }

    public function update(Country $country, array $data): void
    {
        $country->update($data);
    }

    public function delete(Country $country): void
    {
        $country->delete();
    }
}