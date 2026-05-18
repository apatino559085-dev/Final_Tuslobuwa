<x-app-layout>
    @section('header_title', 'User Management')

    <style>
        .page-wrapper { max-width: 1000px; margin: 0 auto; }
        .form-card {
            background: white; border-radius: 20px; padding: 2rem;
            border: 1px solid rgba(123,91,42,0.08); margin-bottom: 2rem;
            box-shadow: 0 4px 20px -4px rgba(74,53,32,0.05);
        }
        .form-card h3 { font-weight: 800; color: var(--text-main); margin-bottom: 1.5rem; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.25rem; align-items: end; }
        .form-group { display: flex; flex-direction: column; gap: 0.5rem; }
        .form-group label { font-size: 0.72rem; color: var(--text-muted); font-weight: 800; text-transform: uppercase; }
        .input-simple {
            background: rgba(123,91,42,0.03); border: 1.5px solid rgba(123,91,42,0.1);
            border-radius: 12px; padding: 0.75rem 1rem; font-size: 0.9rem; outline: none;
        }
        .btn-add {
            background: var(--accent); color: white; border: none; padding: 0.85rem 1.5rem;
            border-radius: 12px; font-weight: 800; cursor: pointer;
        }

        .user-table { width: 100%; border-collapse: collapse; background: white; border-radius: 20px; overflow: hidden; }
        .user-table th { text-align: left; padding: 1rem 1.5rem; font-size: 0.7rem; color: var(--text-muted); background: rgba(250,245,237,0.5); }
        .user-table td { padding: 1.25rem 1.5rem; border-bottom: 1px solid rgba(123,91,42,0.05); }
        
        .role-pill { padding: 4px 10px; border-radius: 6px; font-size: 0.7rem; font-weight: 800; text-transform: uppercase; }
        .role-admin { background: rgba(123,91,42,0.1); color: var(--accent); }
        .role-cashier { background: rgba(0,0,0,0.05); color: #666; }
        .role-staff { background: rgba(39, 174, 96, 0.1); color: #27ae60; }

        .status-badge { width: 10px; height: 10px; border-radius: 50%; display: inline-block; margin-right: 5px; }
        .st-active { background: #2d8a4e; }
        .st-inactive { background: #c0392b; }
    </style>

    <div class="page-wrapper">
        <div class="form-card">
            <h3>Add New System User</h3>
            <form action="{{ route('users.store') }}" method="POST">
                @csrf
                <div class="form-grid">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="name" class="input-simple" placeholder="e.g. John Doe" required>
                    </div>
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="input-simple" placeholder="e.g. cashier1" required>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="input-simple" placeholder="Min 6 chars" required>
                    </div>
                    <div class="form-group">
                        <label>Role</label>
                        <select name="role" class="input-simple" required>
                            <option value="cashier">Cashier</option>
                            <option value="admin">Admin</option>
                            <option value="staff">Staff</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-add">Create User</button>
                </div>
            </form>
        </div>

        <table class="user-table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                <tr>
                    <td>
                        <div style="font-weight: 700;">{{ $u->name }}</div>
                        <div style="font-size: 0.75rem; color: var(--text-muted);">Joined {{ $u->created_at->format('M Y') }}</div>
                    </td>
                    <td style="font-family: monospace;">{{ $u->username }}</td>
                    <td>
                        <span class="role-pill role-{{ $u->role }}">{{ $u->role }}</span>
                    </td>
                    <td>
                        <span class="status-badge st-{{ $u->is_active ? 'active' : 'inactive' }}"></span>
                        <span style="font-size: 0.85rem;">{{ $u->is_active ? 'Active' : 'Inactive' }}</span>
                    </td>
                    <td style="display: flex; gap: 0.75rem;">
                        <form action="{{ route('users.toggle', $u->user_id) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit" style="background:none; border:none; color: var(--accent); font-weight: 700; cursor: pointer; font-size: 0.8rem;">
                                {{ $u->is_active ? 'Deactivate' : 'Activate' }}
                            </button>
                        </form>
                        @if($u->user_id !== auth()->id())
                        <form action="{{ route('users.destroy', $u->user_id) }}" method="POST" onsubmit="return confirm('Delete user?')">
                            @csrf @method('DELETE')
                            <button type="submit" style="background:none; border:none; color:#c0392b; cursor: pointer;">🗑️</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
