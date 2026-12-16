<?php

namespace Webkul\PreOrder\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Webkul\PreOrder\Mail\PreOrderPaymentReminder;
use Webkul\PreOrder\Repositories\PreOrderItemRepository;

class SendPreOrderReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pre-order:send-reminders
        {--days=3 : Remind only about pre-orders whose in-stock mail went out at least this many days ago.}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remind customers whose pre-ordered item is back in stock to pay the remaining amount.';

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
     */
    public function handle(): int
    {
        if (! core()->getConfigData('pre-order.settings.general.enable_pre_order')) {
            $this->components->warn('Pre-ordering is disabled, nothing to remind about.');

            return self::SUCCESS;
        }

        $items = $this->preOrderItemRepository->getRemindableItems((int) $this->option('days'));

        if ($items->isEmpty()) {
            $this->components->info('No pre-order is waiting for its remaining payment.');

            return self::SUCCESS;
        }

        $sent = 0;

        foreach ($items as $item) {
            /**
             * Sent one by one so a single bad address does not stop the rest of the run.
             *
             * The row is touched on success: `getRemindableItems()` filters on `updated_at`,
             * so without this the same customer would be reminded again on every daily run
             * until the balance is paid. Touching it turns the reminder into a nudge every
             * `--days` days.
             */
            try {
                Mail::send(new PreOrderPaymentReminder($item));

                $item->touch();

                $sent++;
            } catch (\Exception $e) {
                report($e);

                $this->components->error("Pre-order #{$item->id}: {$e->getMessage()}");
            }
        }

        $this->components->info("Reminders sent: {$sent} of {$items->count()}.");

        return self::SUCCESS;
    }
}
