<?php

namespace Omnifexit\OmniCore\Jobs\Marketing;

use Omnifexit\OmniCore\Jobs\ServiceJob;

/**
 * A customer of OmniSales that buys marketing or a website, for OmniMarketing's clients. $wanted is false when the
 * customer was deleted or no longer has such a service; the message then carries no customer data.
 */
class SyncClientJob extends ServiceJob
{
    /**
     * @param  array{company_name?: ?string, name?: ?string, contact_person?: ?string, email?: ?string, phone?: ?string}  $client
     */
    public function __construct(
        public readonly int $salesCustomerId,
        public readonly bool $wanted,
        public readonly array $client = [],
    ) {}

    public static function queueName(?string $receiver = null): string
    {
        return 'marketing-client-sync-queue';
    }

    public static function senderKeys(): array
    {
        return ['omnisales' => 'omnisales-omnimarketing'];
    }
}
