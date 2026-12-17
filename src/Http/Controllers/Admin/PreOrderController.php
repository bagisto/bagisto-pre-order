<?php

namespace Webkul\PreOrder\Http\Controllers\Admin;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Webkul\Admin\Http\Controllers\Controller;
use Webkul\PreOrder\DataGrids\Admin\PreOrder;
use Webkul\PreOrder\Mail\ProductInStockNotification;
use Webkul\PreOrder\Repositories\PreOrderItemRepository;

class PreOrderController extends Controller
{
    /**
     * @var int
     */
    public const ONE = 1;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(protected PreOrderItemRepository $preOrderItemRepository) {}

    /**
     * Method to populate the seller order page which will be populated.
     *
     * @return View
     */
    public function index()
    {
        if (request()->ajax()) {
            return datagrid(PreOrder::class)->process();
        }

        return view('pre_order::admin.pre-orders.index');
    }

    /**
     * Mass notify customers for in stock Pre-order products.
     *
     * @return JsonResponse
     */
    public function notifyCustomer()
    {
        $this->validate(request(), [
            'indices' => 'required|array',
            'indices.*' => 'integer|exists:pre_order_items,id',
        ]);

        $preOrderItemIds = request()->input('indices');

        $emailStatus = [
            'success' => [],
            'fail' => [],
        ];

        foreach ($preOrderItemIds as $preOrderItemId) {
            $preOrderItem = $this->preOrderItemRepository->find($preOrderItemId);

            if (! $preOrderItem) {
                $emailStatus['fail'][] = $preOrderItemId;

                continue;
            }

            $result = $this->preOrderItemRepository->canNotifyAble($preOrderItemId);

            if (
                $result
                && $result['isInStock']
                && $result['condition']
            ) {
                try {
                    Mail::send(new ProductInStockNotification($preOrderItem));

                    $this->preOrderItemRepository->update([
                        'email_sent' => self::ONE,
                        'notified_at' => now(),
                    ], $preOrderItem->id);

                    $emailStatus['success'][] = $preOrderItemId;
                } catch (\Exception $e) {
                    report($e);

                    $emailStatus['fail'][] = $preOrderItemId;
                }
            } else {
                $emailStatus['fail'][] = $preOrderItemId;
            }
        }

        if (
            count($emailStatus['success']) > 0
            && count($emailStatus['fail']) == 0
        ) {
            return new JsonResponse([
                'message' => trans('pre_order::app.admin.pre-orders.mass-notify-success'),
            ], 200);
        } elseif (
            count($emailStatus['success']) == 0
            && count($emailStatus['fail']) > 0
        ) {
            return new JsonResponse([
                'message' => trans('pre_order::app.admin.pre-orders.mass-notify-error'),
            ], 500);
        } else {
            return new JsonResponse([
                'message' => trans(
                    'pre_order::app.admin.pre-orders.mass-notify-partial-success',
                    ['order_ids' => implode(', ', $emailStatus['fail'])]
                ),
            ], 200);
        }
    }
}
