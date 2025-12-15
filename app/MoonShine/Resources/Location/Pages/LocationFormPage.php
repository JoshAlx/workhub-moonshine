<?php
declare(strict_types=1);

namespace App\MoonShine\Resources\Location\Pages;

use MoonShine\Laravel\Pages\Crud\FormPage;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;

class LocationFormPage extends FormPage
{
    public function fields(): array
    {
        return [
            Box::make([
                ID::make(),
                Text::make('Nombre de la Sede', 'name')->required(),
                Text::make('Ciudad', 'city')->required(),
                Text::make('Dirección', 'address'),
            ])
        ];
    }
}