<x-layouts.app :title="__('訂單詳情')">

    <div class="flex flex-col gap-6 rounded-xl">

        <div class="bg-white dark:bg-neutral-900 rounded-xl shadow-sm p-6">
            <h2 class="text-2xl font-semibold text-neutral-900 dark:text-white mb-5">
                訂單編號：{{ $order->id }}
            </h2>

            <p class="text-lg text-neutral-700 dark:text-neutral-300 mb-4">
                訂單日期：{{ $order->created_at->format('Y-m-d H:i') }}
            </p>

            <div class="mb-6">
                <h3 class="text-xl font-semibold text-neutral-900 dark:text-white">訂購商品</h3>

                @if($order->orderItems->isEmpty())
                    <p class="text-neutral-500">此訂單目前沒有商品。</p>
                @else
                    <div class="overflow-x-auto mt-4">
                        <table class="min-w-full text-left text-sm">
                            <thead class="border-b border-neutral-200 dark:border-neutral-700">
                            <tr>
                                <th class="py-3 pr-4 font-medium">商品名稱</th>
                                <th class="py-3 pr-4 font-medium">單價</th>
                                <th class="py-3 pr-4 font-medium">數量</th>
                                <th class="py-3 pr-4 font-medium">小計</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($order->orderItems as $orderItem)
                                <tr class="border-b border-neutral-100 dark:border-neutral-800">
                                    <td class="py-3 pr-4">
                                        {{ $orderItem->product->name ?? '商品已下架' }}
                                    </td>
                                    <td class="py-3 pr-4">
                                        ${{ $orderItem->price }}
                                    </td>
                                    <td class="py-3 pr-4">
                                        {{ $orderItem->quantity }}
                                    </td>
                                    <td class="py-3 pr-4 font-semibold">
                                        ${{ $orderItem->price * $orderItem->quantity }}
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

    </div>

</x-layouts.app>
