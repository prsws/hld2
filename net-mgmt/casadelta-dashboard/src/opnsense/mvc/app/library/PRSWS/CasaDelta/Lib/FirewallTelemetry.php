<?php

declare(strict_types=1);

namespace PRSWS\CasaDelta\Lib;

/**
 * Value object for firewall telemetry data.
 * This is a value object that represents the raw telemetry data from the firewall system.
 * It contains all the metrics needed for processing and display, but does not compute derived values
 * (like CPU usage percentage which is computed in the assembler).
 *
 * This object should never be mutated after creation.
 */
final class FirewallTelemetry
{
    public function __construct(
        public readonly ?string $hostname = null,
        public readonly ?string $version = null,
        public readonly ?int $last_boot = null,
        public readonly ?int $uptime_s = null,
        public readonly ?int $cpu_cores = null,
        public readonly ?int $memory_total = null,
        public readonly ?int $v_page_count = null,
        public readonly ?int $v_free_count = null,
        public readonly ?int $v_inactive_count = null,
        public readonly ?int $v_laundry_count = null,
        public readonly ?float $load_avg_1m = null,
        public readonly ?float $load_avg_5m = null,
        public readonly ?float $load_avg_15m = null,
        public readonly ?array $cp_time_before = null,
        public readonly ?array $cp_time_after = null,
        public readonly ?int $disk_total = null,
        public readonly ?int $disk_free = null,
        public readonly ?float $cpu_temperature = null,
        public readonly bool $cpu_temperature_present = false,
        public readonly int $memory_arc_bytes = 0,
        public readonly ?int $pagesize = null,
    ) {
    }

    /**
     * Returns a new instance with all fields set to null except the default values.
 */
    public static function allUnavailable(): self
 {
        return new self(
            hostname: null,
            version: null,
            last_boot: null,
            uptime_s: null,
            cpu_cores: null,
            memory_total: null,
            v_page_count: null,
            v_free_count: null,
            v_inactive_count: null,
            v_laundry_count: null,
            load_avg_1m: null,
            load_avg_5m: null,
            load_avg_15m: null,
            cp_time_before: null,
            cp_time_after: null,
            disk_total: null,
            disk_free: null,
            cpu_temperature: null,
            cpu_temperature_present: false,
            memory_arc_bytes: 0,
            pagesize: null,
        );
    }
}