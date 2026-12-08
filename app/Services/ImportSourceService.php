<?php

namespace App\Services;

use Illuminate\Support\Collection;

class ImportSourceService
{
    public function fromCsvHandle($handle): array
    {
        $headers = fgetcsv($handle);
        if ($headers === false || count(array_filter($headers)) === 0) {
            return [];
        }

        $rows = [];
        while (($row = fgetcsv($handle)) !== false) {
            if (count(array_filter($row, fn ($value) => $value !== null && $value !== '')) === 0) {
                continue;
            }
            $rows[] = $this->combine($headers, $row);
        }

        return $rows;
    }

    public function fromRows(Collection|array $rows): array
    {
        $rows = $rows instanceof Collection ? $rows->toArray() : $rows;
        $headers = array_shift($rows) ?? [];
        if (! is_array($headers) || count(array_filter($headers)) === 0) {
            return [];
        }

        return collect($rows)
            ->filter(fn (array $row) => count(array_filter($row, fn ($value) => $value !== null && $value !== '')) > 0)
            ->map(fn (array $row) => $this->combine($headers, $row))
            ->values()
            ->all();
    }

    public function combine(array $headers, array $row): array
    {
        return array_combine($headers, array_slice(array_pad($row, count($headers), null), 0, count($headers)));
    }
}
