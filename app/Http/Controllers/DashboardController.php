<?php

namespace App\Http\Controllers;

use App\Models\Bucket;
use App\Models\Folder;
use App\Models\StoredFile;

class DashboardController extends Controller
{
    public function index()
    {
        $buckets = Bucket::withCount([
            'folders',
            'files'
        ])->latest()->get();

        $totalBuckets = Bucket::count();
        $totalFolders = Folder::count();
        $totalFiles = StoredFile::count();

        $totalStorage = StoredFile::sum('size');

        return view('dashboard.index', compact(
            'buckets',
            'totalBuckets',
            'totalFolders',
            'totalFiles',
            'totalStorage'
        ));
    }
}