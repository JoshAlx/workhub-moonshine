<?php

declare(strict_types=1);

namespace App\MoonShine\Layouts;

use MoonShine\Laravel\Layouts\AppLayout;
use MoonShine\MenuManager\MenuItem;

class MoonShineLayout extends AppLayout
{
    protected function menu(): array
    {
        return [
            ...parent::menu(),

            \MoonShine\MenuManager\MenuItem::make(
                'Sedes',
                new \App\MoonShine\Resources\Location\LocationResource()
            )->icon('map'),
        ];
    }
}