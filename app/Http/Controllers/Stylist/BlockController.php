<?php

namespace App\Http\Controllers\Stylist;

use App\Http\Controllers\Controller;
use App\Models\StylistBlock;
use Illuminate\Http\Request;

class BlockController extends Controller
{
    public function index(Request $request)
    {
        $blocks = StylistBlock::where('stylist_id', auth()->id())
        ->orderBy('start_at', 'desc')
        ->get();


        return view('stylist.blocks.index', compact('blocks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'start_at' => ['required', 'date'],
            'end_at' => ['required', 'date', 'after:start_at'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        StylistBlock::create([
            'stylist_id' => $request->user()->id,
            'start_at' => $validated['start_at'],
            'end_at' => $validated['end_at'],
            'reason' => $validated['reason'] ?? null,
        ]);

        return back()->with('success', 'Blocked date added.');
    }

    public function destroy(Request $request, StylistBlock $block)
    {
        if ($block->stylist_id !== $request->user()->id) {
            abort(403);
        }

        $block->delete();

        return back()->with('success', 'Blocked date removed.');
    }
}