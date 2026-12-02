<?php

namespace App\Support;

use Illuminate\Support\Collection;

class RekapDsp
{
    private const GROUPS = [
        ['lettu', 'letda'],
        ['peltu', 'pelda', 'serma'],
        ['serka', 'sertu', 'serda'],
        ['kopka', 'koptu', 'kopda'],
        ['praka', 'pratu', 'prada'],
        ['iii/d', 'iii/c'],
        ['ii/d', 'ii/c'],
    ];

    public static function mergeRankCells(Collection $rows): Collection
    {
        $groupByRank = collect(self::GROUPS)->flatMap(fn ($ranks, $group) => array_fill_keys($ranks, $group));

        return $rows->chunkWhile(function (array $row, $key, Collection $chunk) use ($groupByRank) {
            $group = $groupByRank->get(strtolower(trim($row['label'])));

            return $group !== null && $group === $groupByRank->get(strtolower(trim($chunk->last()['label'])));
        })->flatMap(function (Collection $group) {
            if ($group->count() === 1) {
                return $group->values();
            }

            $dsp = $group->sum('dsp');

            return $group->values()->map(fn (array $row, int $index) => $row + [
                'dspRows' => $index === 0 ? $group->count() : 0,
                'groupDsp' => $dsp,
            ]);
        });
    }
}
