<?php

namespace App\Filters\API;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * Class GuideFilter
 *
 * Фильтр для модели Guide, позволяющий накладывать условия
 * на выборку гидов на основе параметров запроса API.
 *
 * Пример использования:
 *   $query = Guide::query();
 *   (new GuideFilter())->apply($query, $request);
 *
 * Поддерживаемые параметры фильтрации:
 * - min_experience: минимальный опыт
 *
 * @package App\Filters\API
 */
class GuideFilter
{
    /**
     * Применяет фильтры к запросу.
     *
     * @param Builder $query   Текущий запрос к модели Guide.
     * @param Request $request HTTP-запрос с параметрами фильтрации.
     * @return Builder         Изменённый запрос.
     */
    public function apply(Builder $query, Request $request): Builder
    {
        $filters = [
            'min_experience' => fn($q, $value) => $q->where('experience_years', '>=', $value),
        ];

        $query->where('is_active', true);

        collect($filters)->each(function ($callback, $param) use ($query, $request) {
            if ($request->filled($param)) {
                $callback($query, $request->get($param));
            }
        });

        return $query;
    }
}
