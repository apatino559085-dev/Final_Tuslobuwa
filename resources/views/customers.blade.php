<x-app-layout>
    @section('header_title', 'Customer Management')

    <style>
        .page-wrapper {
            max-width: 1100px;
            margin: 0 auto;
        }

        .action-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .simple-card {
            background: rgba(255,255,255,0.9);
            border: 1px solid rgba(123,91,42,0.08);
            border-radius: 20px;
            padding: 0;
            overflow: hidden;
            margin-bottom: 2rem;
            box-shadow: 0 4px 20px -4px rgba(74,53,32,0.06);
        }

        .simple-table {
            width: 100%;
            border-collapse: collapse;
        }

        .simple-table th {
            text-align: left;
            padding: 1.25rem 1.5rem;
            font-size: 0.72rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 2px solid rgba(123,91,42,0.08);
            background: rgba(250,245,237,0.5);
        }

        .simple-table td {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(123,91,42,0.06);
            font-size: 0.95rem;
            color: var(--text-main);
        }

        .btn-simple {
            background: var(--accent, #7B5B2A);
            color: white;
            padding: 0.7rem 1.5rem;
            border-radius: 10px;
            border: none;
            font-weight: 700;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 4px 12px rgba(123,91,42,0.2);
        }
        .btn-simple:hover { background: #4A3520; transform: translateY(-1px); }

        .btn-ghost {
            background: transparent;
            border: 1.5px solid rgba(123,91,42,0.12);
            color: var(--text-muted);
            padding: 0.4rem 0.8rem;
            border-radius: 8px;
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-ghost:hover { border-color: var(--accent, #7B5B2A); color: var(--accent, #7B5B2A); }

        .modal-simple {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(45,27,14,0.5); backdrop-filter: blur(8px);
            display: none; align-items: center; justify-content: center; z-index: 1000;
        }
        .modal-content {
            background: #ffffff; border: 1px solid rgba(123,91,42,0.1);
            border-radius: 24px; width: 480px; padding: 2.5rem;
            box-shadow: 0 30px 60px rgba(74,53,32,0.2);
        }

        .input-simple {
            width: 100%; background: rgba(123,91,42,0.04);
            border: 1.5px solid rgba(123,91,42,0.12); border-radius: 10px;
            padding: 0.75rem; color: var(--text-main); font-size: 0.9rem; margin-bottom: 1rem;
            outline: none; font-family: inherit;
            transition: all 0.2s;
        }
        .input-simple:focus {
            border-color: var(--accent, #7B5B2A);
            box-shadow: 0 0 0 3px rgba(123,91,42,0.08);
        }
    </style>

    <div class="page-wrapper">
        <div class="action-header">
            <h2 style="font-weight: 800; font-size: 1.5rem; color: var(--text-main);">Customers</h2>
            <button class="btn-simple" onclick="openAddModal()">+ New Customer</button>
        </div>

        @if(session('success'))
            <div style="background: rgba(34,150,94,0.08); color: #2d8a4e; padding: 1rem 1.25rem; border-radius: 12px; margin-bottom: 1.5rem; border: 1px solid rgba(34,150,94,0.15); font-weight: 500;">
                {{ session('success') }}
            </div>
        @endif

        <div class="simple-card">
            <table class="simple-table">
                <thead>
                    <tr>
                        <th>Customer Name</th>
                        <th>Contact Info</th>
                        <th>Points</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $c)
                    <tr>
                        <td><div style="font-weight: 700;">{{ $c->customer_name }}</div></td>
                        <td>
                            <div style="font-size: 0.9rem;">{{ $c->contact_number ?: '-' }}</div>
                            <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $c->email ?: 'No email' }}</div>
                        </td>
                        <td><strong style="color: var(--accent, #7B5B2A);">{{ $c->points }} pts</strong></td>
                        <td>
                            <div style="display: flex; gap: 0.5rem;">
                                <button class="btn-ghost" onclick="openEditModal({{ json_encode($c) }})">Edit</button>
                                <form action="{{ route('customers.destroy', $c->id) }}" method="POST" onsubmit="return confirm('Remove customer?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" style="background:transparent; border:none; color:#c0392b; font-size:1.1rem; cursor:pointer;">🗑️</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="text-align: center; padding: 4rem; color: var(--text-muted);">No customers found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal -->
    <div id="customer-modal" class="modal-simple">
        <div class="modal-content">
            <h3 id="modal-title" style="margin-bottom: 1.5rem; color: var(--text-main); font-weight: 800;">New Customer</h3>
            <form id="customer-form" method="POST">
                @csrf
                <input type="hidden" name="_method" id="form-method" value="POST">
                
                <label style="font-size: 0.72rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;">FULL NAME</label>
                <input type="text" name="customer_name" id="field-name" required class="input-simple">

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div>
                        <label style="font-size: 0.72rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;">PHONE</label>
                        <input type="text" name="contact_number" id="field-phone" class="input-simple">
                    </div>
                    <div>
                        <label style="font-size: 0.72rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;">LOYALTY POINTS</label>
                        <input type="number" name="points" id="field-points" value="0" class="input-simple">
                    </div>
                </div>

                <label style="font-size: 0.72rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;">EMAIL ADDRESS</label>
                <input type="email" name="email" id="field-email" class="input-simple">

                <div style="display: flex; gap: 1rem; margin-top: 1rem;">
                    <button type="button" onclick="closeModal()" style="flex:1; background:transparent; border:1.5px solid rgba(123,91,42,0.12); color:var(--text-main); padding:0.85rem; border-radius:12px; cursor:pointer; font-weight: 600; transition: all 0.2s;">Cancel</button>
                    <button type="submit" class="btn-simple" style="flex:1; padding:0.85rem;">Save Customer</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('modal-title').innerText = 'Add New Customer';
            document.getElementById('form-method').value = 'POST';
            document.getElementById('customer-form').action = "{{ route('customers.store') }}";
            document.getElementById('field-name').value = '';
            document.getElementById('field-phone').value = '';
            document.getElementById('field-email').value = '';
            document.getElementById('field-points').value = '0';
            document.getElementById('customer-modal').style.display = 'flex';
        }

        function openEditModal(c) {
            document.getElementById('modal-title').innerText = 'Update Customer';
            document.getElementById('form-method').value = 'PUT';
            document.getElementById('customer-form').action = "/customers/" + c.id;
            document.getElementById('field-name').value = c.customer_name;
            document.getElementById('field-phone').value = c.contact_number || '';
            document.getElementById('field-email').value = c.email || '';
            document.getElementById('field-points').value = c.points || '0';
            document.getElementById('customer-modal').style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('customer-modal').style.display = 'none';
        }
    </script>
</x-app-layout>
