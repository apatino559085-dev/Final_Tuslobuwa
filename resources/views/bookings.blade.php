<x-app-layout>
    @section('header_title', 'Bookings')

    <style>
        .page-wrapper {
            max-width: 1000px;
            margin: 0 auto;
        }

        .simple-card {
            background: rgba(255,255,255,0.9);
            border: 1px solid rgba(123,91,42,0.08);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 20px -4px rgba(74,53,32,0.06);
        }

        .card-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.25rem;
            margin-bottom: 1.25rem;
        }

        .input-simple {
            width: 100%;
            background: rgba(255,255,255,0.8);
            border: 1.5px solid rgba(123,91,42,0.12);
            border-radius: 12px;
            padding: 0.75rem 1rem;
            color: var(--text-main);
            font-size: 0.9rem;
            outline: none;
            font-family: inherit;
            transition: all 0.2s;
        }

        .input-simple::placeholder {
            color: rgba(123,91,42,0.35);
        }

        .input-simple:focus {
            border-color: var(--accent, #7B5B2A);
            box-shadow: 0 0 0 3px rgba(123,91,42,0.08);
        }

        .btn-simple {
            background: var(--accent, #7B5B2A);
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 12px;
            border: none;
            font-weight: 700;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 4px 12px rgba(123,91,42,0.2);
        }

        .btn-simple:hover {
            background: #4A3520;
            transform: translateY(-1px);
        }

        /* Table */
        .simple-table {
            width: 100%;
            border-collapse: collapse;
        }

        .simple-table th {
            text-align: left;
            padding: 1rem;
            font-size: 0.72rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 2px solid rgba(123,91,42,0.08);
            background: rgba(250,245,237,0.5);
        }

        .simple-table td {
            padding: 1rem;
            border-bottom: 1px solid rgba(123,91,42,0.06);
            font-size: 0.9rem;
            color: var(--text-main);
        }

        .code-box {
            font-family: monospace;
            background: rgba(192,57,43,0.08);
            padding: 3px 8px;
            border-radius: 6px;
            color: #c0392b;
            font-weight: 700;
            font-size: 0.85rem;
        }

        .status-pill {
            padding: 3px 10px;
            border-radius: 6px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
        }
        .st-pending { background: rgba(234,179,8,0.1); color: #b8860b; }
        .st-confirmed { background: rgba(34,150,94,0.1); color: #2d8a4e; }
        .st-completed { background: rgba(123,91,42,0.1); color: var(--accent, #7B5B2A); }
        .st-cancelled { background: rgba(192,57,43,0.08); color: #c0392b; }

        .status-select {
            background: rgba(255,255,255,0.8);
            border: 1.5px solid rgba(123,91,42,0.12);
            color: var(--text-main);
            border-radius: 6px;
            padding: 3px 6px;
            font-size: 0.8rem;
            font-family: inherit;
            cursor: pointer;
        }
    </style>

    <div class="page-wrapper">
        <!-- Compact Form -->
        <div class="simple-card">
            <div class="card-title">New Reservation</div>
            <form action="/bookings" method="POST">
                @csrf
                <div class="form-row">
                    <input type="text" name="customer_name" class="input-simple" placeholder="Customer Name" required>
                    <input type="text" name="customer_phone" class="input-simple" placeholder="Phone Number">
                    <input type="datetime-local" name="booking_time" class="input-simple" required>
                </div>
                <div class="form-row" style="grid-template-columns: 100px 1fr;">
                    <input type="number" name="pax" class="input-simple" value="1" min="1">
                    <input type="text" name="order_details" class="input-simple" placeholder="Order details (optional)">
                </div>
                <button type="submit" class="btn-simple">Add Booking</button>
            </form>
        </div>

        <!-- Records Table -->
        <div class="simple-card" style="padding: 0; overflow: hidden;">
            <div style="padding: 1.5rem 2rem; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid rgba(123,91,42,0.08); background: rgba(250,245,237,0.3);">
                <span style="font-weight: 700; color: var(--text-main);">Records</span>
                <div style="display: flex; gap: 0.5rem;">
                    <input type="text" id="verify-search" placeholder="Verify Code..." class="input-simple" style="width: 180px; padding: 0.5rem 0.75rem; font-size: 0.85rem;">
                    <button onclick="checkCode()" class="btn-simple" style="padding: 0.5rem 1rem;">Verify</button>
                </div>
            </div>

            <table class="simple-table">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Time</th>
                        <th>Code</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                    <tr>
                        <td>
                            <div style="font-weight: 600;">{{ $booking->customer_name }}</div>
                            <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $booking->pax }} Pax • {{ $booking->customer_phone }}</div>
                        </td>
                        <td>{{ $booking->booking_time->format('h:i A, M d') }}</td>
                        <td><span class="code-box">{{ $booking->reference_code }}</span></td>
                        <td><span class="status-pill st-{{ $booking->status }}">{{ $booking->status }}</span></td>
                        <td>
                            <div style="display: flex; gap: 0.5rem;">
                                <form action="{{ route('bookings.update', $booking) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" class="status-select">
                                        <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="confirmed" {{ $booking->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                        <option value="completed" {{ $booking->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                </form>
                                <form action="{{ route('bookings.destroy', $booking) }}" method="POST" onsubmit="return confirm('Delete?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" style="background:transparent; border:none; cursor:pointer;">🗑️</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" style="text-align: center; color: var(--text-muted); padding: 3rem;">No records.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function checkCode() {
            const input = document.getElementById('verify-search').value.toUpperCase().trim();
            if(!input) return;
            
            let found = false;
            document.querySelectorAll('tbody tr').forEach(row => {
                if(row.innerText.includes(input)) {
                    row.style.background = 'rgba(123, 91, 42, 0.08)';
                    row.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    found = true;
                } else {
                    row.style.background = 'transparent';
                }
            });
            if(!found) alert('Invalid Code');
        }
    </script>
</x-app-layout>
