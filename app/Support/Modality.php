<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;

/** Modalidades do site: esporte + gênero. Chave no formato "futsal-feminino". */
class Modality
{
    public const OPTIONS = [
        'futsal-masculino' => ['Futsal Masculino', 'futsal', 'masculino'],
        'futsal-feminino' => ['Futsal Feminino', 'futsal', 'feminino'],
        'volei-masculino' => ['Vôlei Masculino', 'volei', 'masculino'],
        'volei-feminino' => ['Vôlei Feminino', 'volei', 'feminino'],
    ];

    public static function labels(): array
    {
        return array_map(fn ($o) => $o[0], self::OPTIONS);
    }

    public static function current(?string $key): ?string
    {
        return isset(self::OPTIONS[$key]) ? $key : null;
    }

    /** Filtra qualquer query cujo modelo tenha as colunas sport e gender (Championship ou Team). */
    public static function scope(Builder $q, ?string $key, string $prefix = ''): Builder
    {
        if ($key = self::current($key)) {
            [, $sport, $gender] = self::OPTIONS[$key];
            $q->where($prefix.'sport', $sport)->where($prefix.'gender', $gender);
        }

        return $q;
    }

    public static function label(?string $sport, ?string $gender): string
    {
        $s = ['futsal' => 'Futsal', 'volei' => 'Vôlei'][$sport] ?? 'Esporte';

        return $s.' '.(['masculino' => 'Masculino', 'feminino' => 'Feminino'][$gender] ?? '');
    }
}
