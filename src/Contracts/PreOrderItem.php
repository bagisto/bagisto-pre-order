<?php

namespace Webkul\PreOrder\Contracts;

interface PreOrderItem
{
    /**
     * Pre-order type is partial.
     */
    public const TYPE_PARTIAL = 'partial';

    /**
     * Pre-order type is complete.
     */
    public const TYPE_COMPLETE = 'complete';

    /**
     * Pre-order status is pending.
     */
    public const STATUS_PENDING = 'pending';

    /**
     * Pre-order status is processing.
     */
    public const STATUS_PROCESSING = 'processing';

    /**
     * Pre-order status is completed.
     */
    public const STATUS_COMPLETED = 'completed';

    /**
     * Pre-order status is canceled.
     */
    public const STATUS_CANCELED = 'canceled';
}
