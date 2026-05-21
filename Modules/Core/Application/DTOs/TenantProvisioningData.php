<?php

namespace Modules\Core\Application\DTOs;

readonly class TenantProvisioningData
{
    public function __construct(
        public string $name,
        public string $slug,
        public string $domain,
        public ?int $actorId = null,
    ) {}
}
