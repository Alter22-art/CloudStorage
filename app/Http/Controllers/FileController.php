<?php

namespace App\Http\Controllers;

use App\Models\Bucket;
use App\Models\Folder;
use App\Models\StoredFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileController extends Controller
{
    public function store(Request $request, Bucket $bucket)
    {
        $validated = $request->validate([
            'folder_id' => 'nullable|exists:folders,id',
            'files' => 'required|array|min:1',
            'files.*' => [
                'required',
                'file',
                'max:10240',
                function ($attribute, $file, $fail) {
                    $extension = strtolower(
                        $file->getClientOriginalExtension()
                    );

                    if (!in_array($extension, [
                        'pdf', 'docx', 'xlsx', 'jpg', 'jpeg'
                    ])) {
                        $fail('Format file tidak didukung.');
                    }

                    if ($file->getSize() <= 0) {
                        $fail('File tidak boleh kosong.');
                    }
                },
            ],
        ]);

        $folder = null;

        if (!empty($validated['folder_id'])) {
            $folder = Folder::where('id', $validated['folder_id'])
                ->where('bucket_id', $bucket->id)
                ->firstOrFail();
        }

        foreach ($request->file('files') as $file) {
            $storedName = Str::uuid() . '.' .
                $file->getClientOriginalExtension();

            $path = $file->storeAs(
                'buckets/' . $bucket->id,
                $storedName,
                'public'
            );

            if (!$path) {
                return back()->withErrors([
                    'files' => 'Gagal menyimpan file.'
                ]);
            }

            $bucket->files()->create([
                'folder_id' => $folder?->id,
                'original_name' => $file->getClientOriginalName(),
                'stored_name' => $storedName,
                'path' => $path,
                'mime_type' => $file->getMimeType(),
                'size' => $file->getSize(),
            ]);
        }

        return redirect()
            ->route('buckets.show', $bucket->id)
            ->with('success', 'File berhasil diunggah!');
    }

    public function rename(Request $request, StoredFile $file)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:200',
        ]);

        $originalExtension = pathinfo($file->original_name, PATHINFO_EXTENSION);
        $cleanInputName = trim(pathinfo($validated['name'], PATHINFO_FILENAME));

        if ($cleanInputName === '') {
            return back()->withErrors([
                'name' => 'Nama file tidak boleh kosong.',
            ]);
        }

        $newOriginalName = $originalExtension !== ''
            ? $cleanInputName . '.' . $originalExtension
            : $cleanInputName;

        $file->update([
            'original_name' => $newOriginalName,
        ]);

        return back()->with('success', 'Nama file berhasil diubah!');
    }

    public function download(StoredFile $file)
    {
        abort_unless(
            Storage::disk('public')->exists($file->path),
            404
        );

        return Storage::disk('public')->download(
            $file->path,
            $file->original_name
        );
    }

    public function destroy(StoredFile $file)
    {
        $bucketId = $file->bucket_id;

        Storage::disk('public')->delete($file->path);

        $file->delete();

        return redirect()
            ->route('buckets.show', $bucketId)
            ->with('success', 'File berhasil dihapus!');
    }
}