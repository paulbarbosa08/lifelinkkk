<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class AdminDonorViewController extends Controller
{
    public function index()
    {
        $rows = DB::table('organdonated')
            ->join('donors', 'donors.donor_id', '=', 'organdonated.donor_id')
            ->join('donormedicalinfo', 'donormedicalinfo.donor_id', '=', 'donors.donor_id')
            ->whereNull('organdonated.deleted_at')
            ->select(
                'organdonated.organdonated_id',
                'organdonated.donor_id',
                'donors.donor_fullname',
                'donormedicalinfo.donor_bloodtype',
                'organdonated.organ_donated',
                'donormedicalinfo.donor_healthstatus',
                'donormedicalinfo.donor_remarks'
            )
            ->orderByDesc('organdonated.organdonated_id')
            ->get();

        return view('dashboard.admin-donors', compact('rows'));
    }
}
