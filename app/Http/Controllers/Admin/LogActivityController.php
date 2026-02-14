<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogActivity;

class LogActivityController extends Controller
{
    public function index()
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $logs = LogActivity::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.log.index', compact('logs'));
    }
}