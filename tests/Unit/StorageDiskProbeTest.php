<?php

namespace Tests\Unit;

use App\Services\StorageDiskProbe;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class StorageDiskProbeTest extends TestCase
{
    #[DataProvider('capacities')]
    public function test_disk_measurements_are_consistent_or_explicitly_unavailable(array $capacity, array $expected): void
    {
        $probe = new class($capacity) extends StorageDiskProbe {
            public ?string $seen = null;
            public function __construct(private array $capacity) {}
            protected function readCapacity(string $path): array
            {
                $this->seen = $path;
                return $this->capacity;
            }
        };
        $this->assertSame($expected, $probe->measure(sys_get_temp_dir() . '/erugo-probe-missing/child'));
        $this->assertSame(sys_get_temp_dir(), $probe->seen);
    }

    public static function capacities(): array
    {
        $unknown = ['total' => null, 'free' => null, 'used' => null, 'percent' => null];
        return [
            'partly used' => [[1000, 400], ['total' => 1000, 'free' => 400, 'used' => 600, 'percent' => 60.0]],
            'empty' => [[1000, 1000], ['total' => 1000, 'free' => 1000, 'used' => 0, 'percent' => 0.0]],
            'full' => [[1000, 0], ['total' => 1000, 'free' => 0, 'used' => 1000, 'percent' => 100.0]],
            'failed total' => [[false, 400], $unknown],
            'failed free' => [[1000, false], $unknown],
            'zero total' => [[0, 0], $unknown],
            'invalid free' => [[1000, 1001], $unknown],
            'negative free' => [[1000, -1], $unknown],
        ];
    }
}
