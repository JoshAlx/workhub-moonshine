<?php
declare(strict_types=1);

namespace App\MoonShine\Resources\Location\Pages;

use MoonShine\Laravel\Pages\Crud\IndexPage;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;

class LocationIndexPage extends IndexPage
{
    public function fields(): array
    {
        return [
            ID::make()->sortable(),
            Text::make('Nombre', 'name')->sortable(),
            Text::make('Ciudad', 'city')->sortable(),
            Text::make('Dirección', 'address'),
        ];
    }
}