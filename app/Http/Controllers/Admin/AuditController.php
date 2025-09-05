<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Download;
use App\Models\ReadingHistory;
use Illuminate\Http\Request;

class AuditController extends Controller
{
    public function downloads(Request $request)
    {
        $logs = Download::with(['user', 'book'])->orderByDesc('downloaded_at')->paginate(25);
        return view('admin.logs.downloads', compact('logs'));
    }

    public function readings(Request $request)
    {
        $logs = ReadingHistory::with(['user', 'book'])->orderByDesc('updated_at')->paginate(25);
        return view('admin.logs.readings', compact('logs'));
    }
}
