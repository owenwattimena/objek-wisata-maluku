<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RekomendasiLog;
use Illuminate\Http\Request;

class LogController extends Controller
{
    public function list()
    {
        $data['logs'] = RekomendasiLog::all();
        return view('admin.log.list', $data);
    }

    public function show($id)
    {
         $log = RekomendasiLog::findOrFail($id);
        $rute = json_decode($log->hasil_rute);
        return view('admin.log.show', compact('log', 'rute'));
    }
}
