<?php

namespace App\Http\Controllers;

use App\Models\StoredFile;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'q' => 'nullable|string|max:255',
        ]);

        $keyword = $request->input('q');

        $files = StoredFile::with(['bucket', 'folder'])
            ->when($keyword, function ($query) use ($keyword) {
                $query->where(
                    'original_name',
                    'ILIKE',
                    '%' . $keyword . '%'
                );
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('search.index', compact(
            'files',
            'keyword'
        ));
    }
}
