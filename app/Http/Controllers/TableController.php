<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Table;

class TableController extends Controller
{
    public function index()
    {
        $tables = Table::all();
        return view('admin.tables', compact('tables'));
    }

    public function updateStatus(Request $request, Table $table)
    {
        $request->validate([
            'status' => 'required|in:available,occupied,reserved',
        ]);

        $table->update(['status' => $request->status]);
        return response()->json(['success' => true]);
    }

    public function updatePosition(Request $request, Table $table)
    {
        $request->validate([
            'x_pos' => 'required|integer',
            'y_pos' => 'required|integer',
        ]);

        $table->update([
            'x_pos' => $request->x_pos,
            'y_pos' => $request->y_pos,
        ]);

        return response()->json(['success' => true]);
    }
}
