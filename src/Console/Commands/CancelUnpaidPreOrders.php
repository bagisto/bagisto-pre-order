<?php

namespace Webkul\PreOrder\Console\Commands;

use Illuminate\Console\Command;
use Webkul\PreOrder\Contracts\PreOrderItem;
use Webkul\PreOrder\Repositories\PreOrderItemRepository;

class CancelUnpaidPreOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pre-order:cancel-unpaid
        {--days= : Override the configured window, in days, before an unpaid balance is cancelled.}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cancel pre-orders whose remaining amount has stayed unpaid for the configured number of days.';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(protected PreOrderItemRepository $preOrderItemRepository)
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * Only the pre-order row is cancelled. The order itself is left untouched: it has been
     * paid for in part, so what happens to it is the merchant's decision, not a scheduled
     * job's.
     */
    public function handle(): int
    {
        $days = $this->option('days')
            ?: core()->getConfigData('pre-order.settings.general.auto_cancel_days');

        if (empty($days)) {
            $this->components->warn('No auto-cancel window is configured, nothing to do.');

            return self::SUCCESS;
        }

        $items = $this->preOrderItemRepository->getCancellableItems((int) $days);

        if ($items->isEmpty()) {
            $this->components->info('No unpaid pre-order has passed the window.');

            return self::SUCCESS;
        }

        foreach ($items as $item) {
            $this->preOrderItemRepository->update([
                'status' => PreOrderItem::STATUS_CANCELED,
            ], $item->id);
        }

        $this->components->info("Pre-orders cancelled: {$items->count()}.");

        return self::SUCCESS;
    }
}
