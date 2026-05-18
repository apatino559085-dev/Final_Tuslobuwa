<x-app-layout>
    @section('header_title', 'Table Design')

    <style>
        .floor-plan-container {
            position: relative;
            width: 100%;
            height: 600px;
            background: var(--bg-card);
            background-image: radial-gradient(rgba(92, 58, 33, 0.1) 1px, transparent 1px);
            background-size: 30px 30px;
            border-radius: 30px;
            border: 2px dashed var(--border);
            overflow: hidden;
            box-shadow: inset 0 10px 30px rgba(0,0,0,0.02);
            margin-bottom: 2rem;
        }

        .table-obj {
            position: absolute;
            width: 100px;
            height: 100px;
            background: var(--bg-card);
            backdrop-filter: blur(10px);
            border: 2px solid var(--accent);
            border-radius: 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            cursor: move;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            user-select: none;
            box-shadow: 0 10px 25px rgba(92, 58, 33, 0.05);
            z-index: 10;
        }

        .table-obj:hover {
            box-shadow: 0 15px 35px var(--accent-glow);
            transform: scale(1.05);
            border-color: var(--accent);
        }

        .table-obj.occupied {
            background: var(--accent);
            border-color: var(--accent);
            color: white;
        }

        .table-obj.reserved {
            background: #FFFBEB;
            border-color: #F59E0B;
            color: #D97706;
        }

        .table-name {
            font-weight: 900;
            font-size: 0.9rem;
            margin-bottom: 4px;
        }

        .table-status {
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 800;
            opacity: 0.8;
        }

        .controls-panel {
            background: var(--bg-card);
            padding: 2rem 2.5rem;
            border-radius: 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: var(--shadow-premium);
            margin-bottom: 2rem;
            border: 1px solid var(--border);
        }

        .legend {
            display: flex;
            gap: 1.5rem;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--text-secondary);
        }

        .legend-color {
            width: 14px;
            height: 14px;
            border-radius: 4px;
        }

        .color-available { background: var(--bg-card); border: 1.5px solid var(--accent); }
        .color-occupied { background: var(--accent); }
        .color-reserved { background: #FFFBEB; border: 1.5px solid #F59E0B; }

        .btn-save-layout {
            background: var(--accent);
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 14px;
            font-weight: 800;
            font-size: 0.85rem;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 10px 20px var(--accent-glow);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .btn-save-layout:hover {
            transform: translateY(-2px);
            filter: brightness(1.1);
            box-shadow: 0 15px 30px var(--accent-glow);
        }
    </style>

    <div class="controls-panel">
        <div>
            <h2 style="font-weight: 900; color: var(--text-primary); margin: 0; font-family: 'Playfair Display', serif; font-size: 1.75rem;">Floor Plan Editor</h2>
            <p style="margin: 5px 0 0; color: var(--text-secondary); font-size: 0.85rem; font-weight: 600;">Drag tables to rearrange your physical floor design.</p>
        </div>
        <div class="legend">
            <div class="legend-item"><div class="legend-color color-available"></div> Available</div>
            <div class="legend-item"><div class="legend-color color-occupied"></div> Occupied</div>
            <div class="legend-item"><div class="legend-color color-reserved"></div> Reserved</div>
        </div>
        <button class="btn-save-layout" onclick="savePositions()">
            <i data-lucide="save" style="width:16px; display:inline-block; vertical-align:middle; margin-right:5px;"></i>
            Save Layout
        </button>
    </div>

    <div class="floor-plan-container" id="floorPlan">
        @foreach($tables as $table)
        <div class="table-obj {{ $table->status }}" 
             id="table-{{ $table->table_id }}" 
             data-id="{{ $table->table_id }}"
             style="left: {{ $table->x_pos }}px; top: {{ $table->y_pos }}px;">
            <div class="table-name">{{ $table->name }}</div>
            <div class="table-status">{{ $table->status }}</div>
        </div>
        @endforeach
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const tables = document.querySelectorAll('.table-obj');
            const container = document.getElementById('floorPlan');

            tables.forEach(table => {
                let isDragging = false;
                let startX, startY;
                let initialLeft, initialTop;

                table.addEventListener('mousedown', (e) => {
                    isDragging = true;
                    startX = e.clientX;
                    startY = e.clientY;
                    initialLeft = table.offsetLeft;
                    initialTop = table.offsetTop;
                    table.style.zIndex = 1000;
                });

                document.addEventListener('mousemove', (e) => {
                    if (!isDragging) return;

                    const dx = e.clientX - startX;
                    const dy = e.clientY - startY;

                    let newLeft = initialLeft + dx;
                    let newTop = initialTop + dy;

                    // Constrain to container
                    newLeft = Math.max(0, Math.min(newLeft, container.offsetWidth - table.offsetWidth));
                    newTop = Math.max(0, Math.min(newTop, container.offsetHeight - table.offsetHeight));

                    table.style.left = `${newLeft}px`;
                    table.style.top = `${newTop}px`;
                });

                document.addEventListener('mouseup', () => {
                    if (isDragging) {
                        isDragging = false;
                        table.style.zIndex = 10;
                    }
                });
            });
        });

        async function savePositions() {
            const tables = document.querySelectorAll('.table-obj');
            const btn = document.querySelector('.btn-save-layout');
            const originalText = btn.innerHTML;
            
            btn.disabled = true;
            btn.innerHTML = 'Saving...';

            try {
                for (const table of tables) {
                    const id = table.dataset.id;
                    const x = parseInt(table.style.left);
                    const y = parseInt(table.style.top);

                    await fetch(`/admin/tables/${id}/position`, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ x_pos: x, y_pos: y })
                    });
                }
                
                alert('Layout saved successfully!');
            } catch (error) {
                alert('Failed to save layout.');
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalText;
            }
        }
    </script>
</x-app-layout>
