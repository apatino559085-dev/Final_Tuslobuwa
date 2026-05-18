<x-app-layout>
    @section('header_title', 'Product Management')

    <style>
        .page-header {
            display: flex; align-items: flex-end; justify-content: space-between;
            margin-bottom: 3.5rem; flex-wrap: wrap; gap: 2rem;
        }
        .page-header h2 { font-family: 'Playfair Display', serif; font-size: 2.75rem; font-weight: 900; letter-spacing: -0.02em; color: var(--text-primary); }
        .page-header p { color: var(--text-secondary); font-size: 0.95rem; font-weight: 600; margin-top: 0.5rem; }
        
        .btn-add {
            display: inline-flex; align-items: center; gap: 10px;
            padding: 1rem 2.5rem; background: var(--accent);
            color: white; border: none; border-radius: 20px;
            font-size: 1rem; font-weight: 800; cursor: pointer; transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 10px 25px var(--accent-glow);
            text-transform: uppercase; letter-spacing: 0.1em;
        }
        .btn-add:hover { transform: translateY(-5px); filter: brightness(1.1); box-shadow: 0 15px 35px var(--accent-glow); }

        .search-box select {
            padding: 0.85rem 1.5rem 0.85rem 3.5rem; background: var(--bg-card);
            border: 1px solid var(--border); border-radius: 100px;
            color: var(--text-primary); width: 320px; font-size: 0.95rem; font-weight: 600;
            transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(0,0,0,0.02);
            appearance: none; cursor: pointer;
        }
        .search-box select:focus { outline: none; border-color: var(--accent); width: 350px; box-shadow: 0 8px 25px var(--accent-glow); }
        .search-box svg { position: absolute; left: 1.5rem; top: 50%; transform: translateY(-50%); color: var(--accent); pointer-events: none; }

        /* Menu Grid */
        .menu-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 2.5rem; }
        .dish-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 35px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            flex-direction: column;
            box-shadow: var(--shadow-premium);
        }
        .dish-card:hover { transform: translateY(-12px); border-color: var(--accent); box-shadow: 0 30px 60px -15px rgba(92, 58, 33, 0.15); }
        
        .dish-img-container { width: 100%; height: 220px; position: relative; overflow: hidden; background: #eee; }
        .dish-img { width: 100%; height: 100%; object-fit: cover; transition: 0.6s; }
        .dish-card:hover .dish-img { transform: scale(1.1); }
        
        .dish-info { padding: 2.5rem 2rem; flex-grow: 1; }
        .dish-type { font-size: 0.75rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.15em; color: var(--accent); margin-bottom: 0.5rem; }
        .dish-name { font-family: 'Playfair Display', serif; font-size: 1.6rem; font-weight: 900; margin-bottom: 0.75rem; letter-spacing: -0.01em; color: var(--text-primary); }
        .dish-desc { font-size: 0.9rem; color: var(--text-secondary); line-height: 1.6; margin-bottom: 1.5rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .dish-price { font-size: 1.8rem; font-weight: 900; color: var(--accent); letter-spacing: -0.03em; }

        .dish-actions {
            padding: 1.5rem 2rem;
            background: var(--bg-body);
            display: flex; gap: 0.75rem;
            border-top: 1px solid var(--border);
        }
        .btn-action {
            flex: 1; padding: 0.85rem; border-radius: 14px;
            font-size: 0.75rem; font-weight: 800; cursor: pointer;
            border: 1px solid var(--border); background: var(--bg-card);
            color: var(--text-secondary); transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            text-align: center; text-decoration: none;
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            text-transform: uppercase; letter-spacing: 0.1em;
        }
        .btn-edit:hover { background: var(--accent); color: white; border-color: var(--accent); }
        .btn-toggle-on:hover { background: #10B981; color: white; border-color: #10B981; }
        .btn-toggle-off:hover { background: #F59E0B; color: white; border-color: #F59E0B; }
        .btn-delete-small {
            position: absolute; top: 1rem; left: 1rem; width: 32px; height: 32px;
            background: white; border: 1px solid var(--border); border-radius: 50%;
            display: flex; align-items: center; justify-content: center; color: #EF4444;
            cursor: pointer; opacity: 0.3; transition: 0.3s; z-index: 10;
        }
        .btn-delete-small:hover { opacity: 1; transform: scale(1.1); background: #EF4444; color: white; }

        .dish-card.sold-out { opacity: 0.6; filter: grayscale(0.8); }
        .sold-out-badge {
            position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%) rotate(-15deg);
            background: #EF4444; color: white; padding: 0.5rem 1.5rem; border: 3px solid white;
            font-weight: 900; font-size: 1.2rem; border-radius: 12px; pointer-events: none;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2); z-index: 5;
        }

        /* Modal Refinement */
        .modal-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(92, 58, 33, 0.2); z-index: 1000;
            align-items: center; justify-content: center;
            backdrop-filter: blur(8px); padding: 2rem;
        }
        .modal-overlay.active { display: flex; }
        .modal {
            background: var(--bg-card);
            border: 1px solid var(--border); border-radius: 40px;
            width: 100%; max-width: 550px; max-height: 90vh; overflow-y: auto;
            box-shadow: 0 40px 100px rgba(92, 58, 33, 0.2);
            animation: modalScale 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            padding: 3rem;
        }
        @keyframes modalScale { from { transform: scale(0.9); opacity: 0; } to { transform: scale(1); opacity: 1; } }
        
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem; }
        .modal-header h3 { font-family: 'Playfair Display', serif; font-size: 1.75rem; font-weight: 900; color: var(--text-primary); }
        .modal-close { background: none; border: none; font-size: 1.5rem; color: var(--text-secondary); cursor: pointer; }

        .form-group { margin-bottom: 1.5rem; }
        .form-group label { display: block; font-size: 0.7rem; font-weight: 800; text-transform: uppercase; color: var(--accent); margin-bottom: 0.5rem; }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%; padding: 1rem; border-radius: 12px; border: 1px solid var(--border);
            background: var(--bg-body); color: var(--text-primary); font-family: inherit; outline: none;
        }
        .form-group input:focus { border-color: var(--accent); }

        .modal-footer { display: flex; gap: 1rem; margin-top: 2.5rem; }
        .btn-cancel { flex: 1; padding: 1rem; border-radius: 12px; border: 1px solid var(--border); background: none; font-weight: 700; cursor: pointer; color: var(--text-secondary); }
        .btn-save { flex: 2; padding: 1rem; border-radius: 12px; border: none; background: var(--accent); color: white; font-weight: 800; cursor: pointer; text-transform: uppercase; letter-spacing: 0.1em; }
        
        .img-preview { width: 100%; height: 180px; border-radius: 20px; object-fit: cover; border: 1px solid var(--border); margin-top: 1rem; }
        
        @media(max-width:640px){
            .page-header { flex-direction: column; align-items: flex-start; }
            .search-box input { width: 100%; }
        }
    </style>

    <div class="page-header">
        <div>
            <h2>Product Management</h2>

        </div>
        <div style="display: flex; gap: 1.5rem; align-items: center; flex-wrap: wrap;">
            <div class="search-box" style="position: relative;">
                <select id="menu-category-filter">
                    <option value="all">All Products</option>
                    @foreach($dishTypes as $key => $label)
                        <option value="{{ $label }}">{{ $label }}</option>
                    @endforeach
                </select>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg>
            </div>
            <button class="btn-add" onclick="openModal('add-modal')">
                <i data-lucide="plus-circle"></i> Add Product
            </button>
        </div>
    </div>

    <div class="menu-grid">
        @foreach($menuItems as $item)
        <div class="dish-card {{ !$item->is_available ? 'sold-out' : '' }}">
            <div class="dish-img-container">
                @if(!$item->is_available)
                    <div class="sold-out-badge">SOLD OUT</div>
                @endif

                @if($item->image)
                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="dish-img">
                @else
                    <div class="dish-img" style="background: var(--bg-body); display: flex; align-items: center; justify-content: center; color: var(--text-secondary); opacity: 0.5;">
                        <i data-lucide="image" size="48"></i>
                    </div>
                @endif
                
                <div class="dish-type" style="position: absolute; top: 1.5rem; right: 1.5rem; background: var(--bg-card); padding: 0.5rem 1rem; border-radius: 12px; font-weight: 800; box-shadow: 0 4px 10px rgba(0,0,0,0.05); color: var(--accent);">
                    {{ $dishTypes[$item->type] ?? $item->type }}
                </div>
            </div>
            <div class="dish-info">
                <div class="dish-name">{{ $item->name }}</div>
                <div class="dish-desc">{{ $item->description ?: 'No description provided.' }}</div>
                <div class="dish-footer" style="display: flex; justify-content: space-between; align-items: center;">
                    <div class="dish-price">₱{{ number_format($item->price, 2) }}</div>
                </div>
            </div>
            <div class="dish-actions">
                <button class="btn-action btn-edit" onclick="openEditModal(@js($item))" title="Edit Product">
                    <i data-lucide="edit-3"></i> Edit
                </button>
                
                <form method="POST" action="{{ route('admin.menu.toggle', $item->product_id) }}" style="flex: 1;">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn-action {{ $item->is_available ? 'btn-toggle-off' : 'btn-toggle-on' }}" style="width: 100%;">
                        @if($item->is_available)
                            <i data-lucide="slash"></i> Sold Out
                        @else
                            <i data-lucide="check-circle"></i> Available
                        @endif
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

    <!-- MODALS -->
    <div class="modal-overlay" id="add-modal">
        <div class="modal">
            <div class="modal-header">
                <h3>Add New Product</h3>
                <button class="modal-close" onclick="closeModal('add-modal')">✕</button>
            </div>
            <form method="POST" action="{{ route('admin.menu.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Product Name *</label>
                        <input type="text" name="name" required placeholder="e.g. Pork BBQ">
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" placeholder="Describe this dish..."></textarea>
                    </div>
                    <div class="form-group">
                        <label>Type *</label>
                        <select name="type" required>
                            @foreach($dishTypes as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Price (₱) *</label>
                        <input type="number" name="price" step="0.01" min="0" required placeholder="0.00">
                    </div>
                    <div class="form-group">
                        <label>Image</label>
                        <input type="file" name="image" accept="image/*" onchange="previewImg(this,'add-preview')">
                        <img id="add-preview" class="img-preview" style="display:none">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('add-modal')">Cancel</button>
                    <button type="submit" class="btn-save">Create Product</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal-overlay" id="edit-modal">
        <div class="modal">
            <div class="modal-header">
                <h3>Edit Product</h3>
                <button class="modal-close" onclick="closeModal('edit-modal')">✕</button>
            </div>
            <form method="POST" id="edit-form" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label>Product Name *</label>
                        <input type="text" id="edit-name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea id="edit-desc" name="description"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Type *</label>
                        <select id="edit-type" name="type" required>
                            @foreach($dishTypes as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Price (₱) *</label>
                        <input type="number" id="edit-price" name="price" step="0.01" min="0" required>
                    </div>
                    <div class="form-group">
                        <label>Image</label>
                        <input type="file" name="image" accept="image/*" onchange="previewImg(this,'edit-preview')">
                        <img id="edit-preview" class="img-preview" style="display:none">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('edit-modal')">Cancel</button>
                    <button type="submit" class="btn-save">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal(id){document.getElementById(id).classList.add('active')}
        function closeModal(id){document.getElementById(id).classList.remove('active')}
        function previewImg(input,previewId){
            const preview=document.getElementById(previewId);
            if(input.files&&input.files[0]){
                const reader=new FileReader();
                reader.onload=e=>{preview.src=e.target.result;preview.style.display='block'};
                reader.readAsDataURL(input.files[0]);
            }
        }
        function openEditModal(item){
            document.getElementById('edit-form').action='/admin/menu/'+item.product_id;
            document.getElementById('edit-name').value=item.name;
            document.getElementById('edit-desc').value=item.description||'';
            document.getElementById('edit-type').value=item.type;
            document.getElementById('edit-price').value=item.price;
            const preview=document.getElementById('edit-preview');
            if(item.image){preview.src='/image-serve/'+item.image;preview.style.display='block'}
            else{preview.style.display='none'}
            openModal('edit-modal');
        }
        
        document.getElementById('menu-category-filter').addEventListener('change', function(e) {
            const selectedType = e.target.value.toLowerCase();
            const cards = document.querySelectorAll('.dish-card');
            
            cards.forEach(card => {
                const cardType = card.querySelector('.dish-type').textContent.trim().toLowerCase();
                const isVisible = selectedType === 'all' || cardType === selectedType;
                card.style.display = isVisible ? 'flex' : 'none';
            });
        });

        document.querySelectorAll('.modal-overlay').forEach(o=>{
            o.addEventListener('click',e=>{if(e.target===o)o.classList.remove('active')});
        });
    </script>
</x-app-layout>
