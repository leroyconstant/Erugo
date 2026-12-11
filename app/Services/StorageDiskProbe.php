<?php

namespace App\Services;

class StorageDiskProbe
{
    /** Measure the filesystem containing the share directory, not the container root. */
    public function measure(string $path): array
    {
        while (!is_dir($path) && dirname($path) !== $path) {
            $path = dirname($path);
        }

        [$total, $free] = $this->readCapacity($path);
        if ($total === false || $free === false || !is_finite((float) $total)
            || !is_finite((float) $free) || $total <= 0 || $free < 0 || $free > $total) {
            return ['total' => null, 'free' => null, 'used' => null, 'percent' => null];
        }

        return [
            'total' => $total,
            'free' => $free,
            'used' => $total - $free,
            'percent' => round((($total - $free) / $total) * 100, 1),
        ];
    }

    protected function readCapacity(string $path): array
    {
        // A failed measurement must remain unknown, rather than look like an empty disk.
        return [@disk_total_space($path), @disk_free_space($path)];
    }
}
