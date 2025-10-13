<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


class ScanController extends Controller
{
    public function show(Request $request)
    {
        $data = json_decode($request->query('data'), true);

        if (!$data) {
            return response()->view('admin.scan.error', [], 400);
        }

        return view('admin.scan.view', compact('data'));
    }
}

