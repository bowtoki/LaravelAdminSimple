<?php

function diskFilePath($disk, $filepath)
{
    return config('filesystems.disks.' . $disk . '.root') . '/' . $filepath;
}

function getDataDateRangePicker(?string $value): array
{
    if (!$value) {
        return [null, null];
    }
    [$start, $end] = array_map('trim', explode(' - ', $value));

    $startDate = \Carbon\Carbon::parse(str_replace('/', '-', $start));
    $endDate   = \Carbon\Carbon::parse(str_replace('/', '-', $end));

    return [$startDate, $endDate];
}

