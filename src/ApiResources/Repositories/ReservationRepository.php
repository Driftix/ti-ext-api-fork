<?php

declare(strict_types=1);

namespace Igniter\Api\ApiResources\Repositories;

use Igniter\Api\Classes\AbstractRepository;
use Igniter\Reservation\Models\Reservation;

class ReservationRepository extends AbstractRepository
{
    protected ?string $modelClass = Reservation::class;

    protected static $locationAwareConfig = [];
    protected static $customerAwareConfig = [];

    public function create(Model|EloquentModel $model, array $attributes): Model|EloquentModel {
        $reservation = parent::create($model, $attributes);
            if (!empty($attributes['tables'])) {
                $reservation->assignTables($attributes['tables']);
            }
            return $reservation;
    }
}
