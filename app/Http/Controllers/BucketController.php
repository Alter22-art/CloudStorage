<?php

namespace App\Http\Controllers;

use App\Models\Bucket;
use App\Models\Folder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BucketController extends Controller
{
    public function index()
    {
        $buckets = Bucket::withCount([
            'folders',
            'files'
        ])->latest()->get();

        return view('buckets.index', compact('buckets'));
    }

    // Membuat bucket baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:buckets,name',
            'description' => 'nullable|string|max:1000',
        ], [
            'name.required' => 'Nama bucket wajib diisi.',
            'name.unique' => 'Nama bucket sudah digunakan.',
        ]);

        Bucket::create($validated);

        return redirect()
            ->route('buckets.index')
            ->with('success', 'Bucket berhasil dibuat!');
    }

    // Mengubah bucket
    public function update(Request $request, Bucket $bucket)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('buckets', 'name')->ignore($bucket->id),
            ],
            'description' => 'nullable|string|max:1000',
        ], [
            'name.required' => 'Nama bucket wajib diisi.',
            'name.unique' => 'Nama bucket sudah digunakan.',
        ]);

        $bucket->update($validated);

        return redirect()
            ->route('buckets.index')
            ->with('success', 'Bucket berhasil diperbarui!');
    }

    // Menghapus bucket
    public function destroy(Bucket $bucket)
    {
        // Bucket tidak boleh dihapus jika masih berisi folder atau file
        if ($bucket->folders()->exists() || $bucket->files()->exists()) {
            return redirect()
                ->route('buckets.index')
                ->with('error', 'Bucket tidak bisa dihapus karena masih memiliki folder atau file.');
        }

        $bucket->delete();

        return redirect()
            ->route('buckets.index')
            ->with('success', 'Bucket berhasil dihapus!');
    }

    // Menampilkan halaman utama bucket
    public function show(Bucket $bucket)
    {
        $bucket->load('folders');

        $folders = $bucket->folders
            ->whereNull('parent_id')
            ->sortBy('name');

        $files = $bucket->files()
            ->whereNull('folder_id')
            ->latest()
            ->get();

        $currentFolder = null;
        $breadcrumbs = collect();

        return view('buckets.show', compact(
            'bucket',
            'folders',
            'files',
            'currentFolder',
            'breadcrumbs'
        ));
    }

    // Membuka folder dan menampilkan isinya
    public function showFolder(Bucket $bucket, Folder $folder)
    {
        abort_unless($folder->bucket_id == $bucket->id, 404);

        $bucket->load('folders');

        $folders = $folder->children()
            ->orderBy('name')
            ->get();

        $files = $folder->files()
            ->latest()
            ->get();

        $breadcrumbs = collect();
        $parent = $folder;

        while ($parent) {
            $breadcrumbs->prepend($parent);
            $parent = $parent->parent;
        }

        $currentFolder = $folder;

        return view('buckets.show', compact(
            'bucket',
            'folders',
            'files',
            'currentFolder',
            'breadcrumbs'
        ));
    }
}
