<x-app-layout>
    @section('header_title', 'Menu Management')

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

        .status-pill {
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 0.72rem;
            font-weight: 700;
            cursor: pointer;
            border: none;
            text-transform: uppercase;
            transition: all 0.2s;
        }
        .st-available { background: rgba(34, 150, 94, 0.1); color: #2d8a4e; }
        .st-unavailable { background: rgba(192, 57, 43, 0.1); color: #c0392b; }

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

        /* Modal Styles */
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
        
        /* Select Styling */
        select.input-simple {
            background: rgba(255,255,255,0.9);
            color: var(--text-main);
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%237B5B2A' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 1em;
        }

        .modal-footer {
            display: flex;
            gap: 0.75rem;
            margin-top: 1rem;
        }

        .btn-modal {
            flex: 1;
            padding: 0.85rem;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.2s;
        }
    </style>

    <div class="page-wrapper">
        <div class="action-header">
            <h2 style="font-weight: 800; font-size: 1.5rem; color: var(--text-main);">Food Menu</h2>
            <button class="btn-simple" onclick="openAddModal()">+ New Item</button>
        </div>

        <div class="simple-card">
            <table class="simple-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Item Name</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($menuItems as $item)
                    <tr>
                        <td style="color: var(--text-muted); font-size: 0.8rem;">#{{ $item->menu_item_id }}</td>
                        <td style="font-weight: 700;">{{ $item->name }}</td>
                        <td style="font-weight: 800; color: var(--accent, #7B5B2A);">₱{{ number_format($item->price, 2) }}</td>
                        <td>
                            <div style="display: flex; gap: 0.5rem;">
                                <button onclick="openEditModal({{ json_encode($item) }})" class="btn-ghost">Edit</button>
                                <form action="{{ route('menu.destroy', $item->menu_item_id) }}" method="POST" onsubmit="return confirm('Delete this item?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" style="background:transparent; border:none; color:#c0392b; font-size:1rem; cursor:pointer;">🗑️</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal -->
    <div id="item-modal" class="modal-simple">
        <div class="modal-content">
            <h3 id="modal-title" style="margin-bottom: 1.5rem; color: var(--text-main); font-weight: 800;">Add Item</h3>
            <form id="item-form" method="POST">
                @csrf
                <input type="hidden" name="_method" id="form-method" value="POST">
                
                <div class="form-group" style="margin-bottom: 1.25rem;">
                    <label style="font-size: 0.72rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; display: block; margin-bottom: 0.5rem;">ITEM NAME</label>
                    <input type="text" name="name" id="field-name" required class="input-simple">
                </div>

                <div class="form-group" style="margin-bottom: 1.25rem;">
                    <label style="font-size: 0.72rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; display: block; margin-bottom: 0.5rem;">DESCRIPTION</label>
                    <textarea name="description" id="field-description" class="input-simple" style="min-height: 80px;"></textarea>
                </div>

                <div class="form-group" style="margin-bottom: 2rem;">
                    <label style="font-size: 0.72rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; display: block; margin-bottom: 0.5rem;">PRICE (₱)</label>
                    <input type="number" step="0.01" name="price" id="field-price" required class="input-simple">
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-modal" onclick="closeModal()" style="background:transparent; border:1.5px solid rgba(123,91,42,0.12); color:var(--text-main);">Cancel</button>
                    <button type="submit" class="btn-modal" style="background:var(--accent, #7B5B2A); border:none; color:white; box-shadow: 0 4px 12px rgba(123,91,42,0.2);">Save Food Item</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('modal-title').innerText = 'Add New Food';
            document.getElementById('form-method').value = 'POST';
            document.getElementById('item-form').action = "{{ route('menu.store') }}";
            document.getElementById('field-name').value = '';
            document.getElementById('field-description').value = '';
            document.getElementById('field-price').value = '';
            document.getElementById('item-modal').style.display = 'flex';
        }

        function openEditModal(item) {
            document.getElementById('modal-title').innerText = 'Update Item';
            document.getElementById('form-method').value = 'PUT';
            document.getElementById('item-form').action = "/menu/" + item.menu_item_id;
            document.getElementById('field-name').value = item.name;
            document.getElementById('field-description').value = item.description || '';
            document.getElementById('field-price').value = item.price;
            document.getElementById('item-modal').style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('item-modal').style.display = 'none';
        }
    </script>
</x-app-layout>
