<?php
declare(strict_types=1);

// 👇 CAMBIO IMPORTANTE: El namespace incluye la carpeta 'Location'
namespace App\MoonShine\Resources\Location;

use Illuminate\Database\Eloquent\Model;
use App\Models\Location;

// 👇 Importamos las páginas desde la subcarpeta local 'Pages'
use App\MoonShine\Resources\Location\Pages\LocationIndexPage;
use App\MoonShine\Resources\Location\Pages\LocationFormPage;
use App\MoonShine\Resources\Location\Pages\LocationDetailPage;

use MoonShine\Laravel\Resources\ModelResource;

class LocationResource extends ModelResource
{
    protected string $model = Location::class;
    protected string $title = 'Sedes';

    protected function pages(): array
    {
        return [
            LocationIndexPage::class,
            LocationFormPage::class,
            LocationDetailPage::class,
        ];
    }

    public function rules(Model $item): array
    {
        return [
            'name' => ['required', 'string', 'min:3'],
            'city' => ['required', 'string'],
        ];
    }
}