<x-layouts.app :title="__('購物車')">

    <div class="flex flex-col gap-6 rounded-xl">

        <!-- 購物車統計區塊 -->
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">

            <!-- 統計卡片：購物車項目數量 -->
            <div class="aspect-video rounded-xl border border-neutral-200 dark:border-neutral-700 p-6 bg-white dark:bg-neutral-900 shadow-sm">
                <h2 class="text-md font-medium text-neutral-600 dark:text-neutral-300">購物車項目</h2>
                <p class="mt-2 text-4xl font-bold text-neutral-900 dark:text-white">
                    {{ $cartItems->count() }}
                </p>
                <p class="text-xs text-neutral-500 mt-1">目前加入的商品數量</p>
            </div>

            <!-- 統計卡片：總金額 -->
            <div class="aspect-video rounded-xl border border-neutral-200 dark:border-neutral-700 p-6 bg-white dark:bg-neutral-900 shadow-sm">
                <h2 class="text-md font-medium text-neutral-600 dark:text-neutral-300">總金額</h2>
                <p class="mt-2 text-4xl font-bold text-neutral-900 dark:text-white">
                    ${{ $cartItems->sum(fn($item) => $item->price * $item->quantity) }}
                </p>
                <p class="text-xs text-neutral-500 mt-1">以目前的商品與數量計算</p>
            </div>

            <!-- 統計卡片：購物車狀態 -->
            <div class="aspect-video rounded-xl border border-neutral-200 dark:border-neutral-700 p-6 bg-white dark:bg-neutral-900 shadow-sm">
                <h2 class="text-md font-medium text-neutral-600 dark:text-neutral-300">購物車狀態</h2>
                <p class="mt-2 text-base font-semibold text-neutral-900 dark:text-white">
                    {{ $cartItems->isEmpty() ? '購物車目前沒有商品' : '已加入商品，隨時可以結帳' }}
                </p>
                <p class="text-xs text-neutral-500 mt-1">狀態會依商品調整顯示</p>
            </div>

        </div>

        <!-- 購物車項目詳細 -->
        <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 p-6 bg-white dark:bg-neutral-900 shadow-sm">
            <h2 class="text-2xl font-semibold text-neutral-900 dark:text-white mb-5">購物車明細</h2>

            @if($cartItems->isEmpty())
                <p class="text-neutral-500 text-sm">目前沒有加入任何商品，逛逛商店來看看想買什麼吧！</p>
            @else
                <!-- 顯示購物車內容 -->
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="border-b border-neutral-200 dark:border-neutral-700 text-neutral-600 dark:text-neutral-300">
                        <tr>
                            <th class="py-3 pr-4 font-medium">商品名稱</th>
                            <th class="py-3 pr-4 font-medium">單價</th>
                            <th class="py-3 pr-4 font-medium">數量</th>
                            <th class="py-3 pr-4 font-medium">小計</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($cartItems as $cartItem)
                            <tr class="border-b border-neutral-100 dark:border-neutral-800">
                                <td class="py-3 pr-4">
                                    {{ $cartItem->product->name ?? '商品已下架' }} <!-- 顯示商品名稱 -->
                                </td>

                                <td class="py-3 pr-4">
                                    ${{ $cartItem->price }} <!-- 顯示單價 -->
                                </td>

                                <td class="py-3 pr-4">
                                    {{ $cartItem->quantity }} <!-- 顯示數量 -->
                                </td>

                                <td class="py-3 pr-4 font-semibold">
                                    ${{ $cartItem->price * $cartItem->quantity }} <!-- 顯示小計 -->
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

</x-layouts.app>
