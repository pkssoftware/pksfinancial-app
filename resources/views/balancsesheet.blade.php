<div class="container mx-auto mt-10">
    <h1 class="text-2xl font-bold">Balance Sheet</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-6">
        <!-- ASSETS -->
        <div class="bg-white p-6 rounded shadow">
            <h2 class="text-xl font-semibold border-b pb-2 mb-4">Assets</h2>
            <ul>
                @foreach ($assets as $asset)
                    <li class="flex justify-between py-2 border-b">
                        <span>{{ $asset->name }}</span>
                        <span>${{ number_format($asset->net_balance, 2) }}</span>
                    </li>
                @endforeach
            </ul>
            <div class="flex justify-between font-bold mt-4">
                <span>Total Assets</span>
                <span>${{ number_format($totalAssets, 2) }}</span>
            </div>
        </div>

        <!-- LIABILITIES & EQUITY -->
        <div class="bg-white p-6 rounded shadow">
            <h2 class="text-xl font-semibold border-b pb-2 mb-4">Liabilities & Equity</h2>
            
            <h3 class="font-bold mt-2">Liabilities</h3>
            <ul>
                @foreach ($liabilities as $liability)
                    <li class="flex justify-between py-2 border-b">
                        <span>{{ $liability->name }}</span>
                        <span>${{ number_format($liability->net_balance, 2) }}</span>
                    </li>
                @endforeach
            </ul>
            
            <h3 class="font-bold mt-4">Equity</h3>
            <ul>
                @foreach ($equity as $eq)
                    <li class="flex justify-between py-2 border-b">
                        <span>{{ $eq->name }}</span>
                        <span>${{ number_format($eq->net_balance, 2) }}</span>
                    </li>
                @endforeach
            </ul>
            
            <div class="flex justify-between font-bold mt-6 border-t pt-2">
                <span>Total Liabilities & Equity</span>
                <span>${{ number_format($liabilitiesAndEquity, 2) }}</span>
            </div>
        </div>
    </div>
</div>