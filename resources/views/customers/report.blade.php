<x-app-layout>
    @section('header_title', 'Daily Customer Report')

    <div style="max-width: 900px; margin: 0 auto; padding: 2rem;">
        <div style="background: #ffffff; border-radius: 32px; padding: 3rem; border: 1px solid rgba(123, 91, 42, 0.1); box-shadow: 0 10px 30px -10px rgba(0,0,0,0.05);">
            <div style="text-align: center; margin-bottom: 3rem;">
                <h1 style="font-size: 1.75rem; font-weight: 900; color: #2D1B0E; margin-bottom: 0.5rem;">Daily Activity Report</h1>
                <p style="color: #8B7355; font-weight: 600;">{{ now()->format('l, F d, Y') }}</p>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 4rem;">
                <div style="background: #FAF5ED; padding: 2rem; border-radius: 24px; text-align: center;">
                    <span style="font-size: 3rem; font-weight: 900; color: #7B5B2A;">{{ $todayCustomers->count() }}</span>
                    <p style="text-transform: uppercase; font-size: 0.8rem; font-weight: 800; color: #8B7355; letter-spacing: 1px; margin-top: 10px;">New Registrations</p>
                </div>
                <div style="background: #FAF5ED; padding: 2rem; border-radius: 24px; text-align: center;">
                    <span style="font-size: 3rem; font-weight: 900; color: #7B5B2A;">{{ $todayVisits->count() }}</span>
                    <p style="text-transform: uppercase; font-size: 0.8rem; font-weight: 800; color: #8B7355; letter-spacing: 1px; margin-top: 10px;">Total Visits Today</p>
                </div>
            </div>

            <h3 style="font-size: 1.1rem; font-weight: 800; color: #2D1B0E; margin-bottom: 1.5rem;">Today's Active Customers</h3>
            <div style="background: #ffffff; border-radius: 20px; border: 1px solid rgba(123, 91, 42, 0.05); overflow: hidden;">
                @forelse($todayVisits as $customer)
                    <div style="padding: 1rem 1.5rem; border-bottom: 1px solid rgba(123, 91, 42, 0.05); display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-weight: 700; color: #2D1B0E;">{{ $customer->customer_name }}</span>
                        <span style="font-family: monospace; font-size: 0.8rem; color: #8B7355;">{{ $customer->customer_code }}</span>
                    </div>
                @empty
                    <div style="padding: 3rem; text-align: center; color: #8B7355;">No customer activity recorded yet today.</div>
                @endforelse
            </div>

            <div style="margin-top: 3rem; text-align: center;">
                <button onclick="window.print()" style="padding: 0.75rem 2rem; background: #7B5B2A; color: white; border: none; border-radius: 12px; font-weight: 800; cursor: pointer;">Print Report</button>
            </div>
        </div>
    </div>
</x-app-layout>
