<?php

namespace App\Http\Controllers;

use App\Models\Bucket;
use App\Models\Folder;
use Illuminate\Http\Request;

class FolderController extends Controller
{
    public function store(Request $request, Bucket $bucket)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:folders,id',
        ]);

        if (!empty($validated['parent_id'])) {
            Folder::where('id', $validated['parent_id'])
                ->where('bucket_id', $bucket->id)
                ->firstOrFail();
        }

        $bucket->folders()->create([
            'name' => $validated['name'],
            'parent_id' => $validated['parent_id'] ?? null,
        ]);

        return back()->with('success', 'Folder berhasil dibuat!');
    }

    public function update(Request $request, Folder $folder)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $folder->name = $validated['name'];
        $folder->save();

        return back()->with('success', 'Nama folder berhasil diperbarui!');
    }

    public function destroy(Folder $folder)
    {
        $bucketId = $folder->bucket_id;

        $folder->delete();

        return redirect()
            ->route('buckets.show', $bucketId)
            ->with('success', 'Folder berhasil dihapus!');
    }
}
