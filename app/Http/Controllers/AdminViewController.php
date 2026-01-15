<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class AdminViewController extends Controller
{
    public function donors()
{
    /**
     * ✅ Get latest medical info per donor (so no duplicate rows in admin donors list)
     */
    $latestMedical = DB::table('donormedicalinfo as dm1')
        ->select('dm1.*')
        ->join(DB::raw('(SELECT donor_id, MAX(donor_medical_id) AS max_id FROM donormedicalinfo GROUP BY donor_id) x'), function ($join) {
            $join->on('dm1.donor_id', '=', 'x.donor_id')
                 ->on('dm1.donor_medical_id', '=', 'x.max_id');
        });

    $rows = DB::table('organdonated')
        ->join('donors', 'donors.donor_id', '=', 'organdonated.donor_id')
        ->leftJoinSub($latestMedical, 'latest_med', function ($join) {
            $join->on('latest_med.donor_id', '=', 'donors.donor_id');
        })
        ->whereNull('organdonated.deleted_at')
        ->select(
            'organdonated.donation_id',
            'organdonated.donor_id',
            'donors.donor_fullname',
            'latest_med.donor_bloodtype',
            'organdonated.organ_donated',
            'latest_med.donor_healthstatus',
            'organdonated.remark'
        )
        ->orderByDesc('organdonated.donation_id') // ✅ descending latest first
        ->get();

    return view('dashboard.admin-donors', compact('rows'));
}


    public function rejectDonation($organdonated_id)
    {
        DB::table('organdonated')
            ->where('donation_id', $organdonated_id)
            ->update([
                'remark' => 'rejected',
                'deleted_at' => now(),
            ]);

        return redirect()->back()->with('success', 'Donation record rejected.');
    }

    public function recipients()
    {
        // ✅ latest organneeded per receiver (and hide Completed)
        $latestNeeded = DB::table('organneeded as on1')
            ->select('on1.*')
            ->join(DB::raw('(SELECT receiver_id, MAX(organ_needed_id) AS max_id FROM organneeded GROUP BY receiver_id) x'), function ($join) {
                $join->on('on1.receiver_id', '=', 'x.receiver_id')
                     ->on('on1.organ_needed_id', '=', 'x.max_id');
            })
            ->where('on1.status', '!=', 'Completed');

        // ✅ latest receivermedicalinfo per receiver (PREVENT DUPLICATES!)
        $latestMedical = DB::table('receivermedicalinfo as rm1')
            ->select('rm1.*')
            ->join(DB::raw('(SELECT receiver_id, MAX(receiver_medical_id) AS max_id FROM receivermedicalinfo GROUP BY receiver_id) y'), function ($join) {
                $join->on('rm1.receiver_id', '=', 'y.receiver_id')
                     ->on('rm1.receiver_medical_id', '=', 'y.max_id');
            });

        $recipients = DB::table('receivers')
            ->leftJoinSub($latestMedical, 'latest_med', function ($join) {
                $join->on('latest_med.receiver_id', '=', 'receivers.receiver_id');
            })
            ->leftJoinSub($latestNeeded, 'latest_need', function ($join) {
                $join->on('latest_need.receiver_id', '=', 'receivers.receiver_id');
            })
            ->whereNotNull('latest_need.organ_needed_id')
            ->select(
                'receivers.receiver_id',
                'receivers.receiver_fullname',
                'receivers.receiver_email',
                'receivers.receiver_contactno',
                'receivers.receiver_sex',
                'receivers.receiver_age',
                'latest_med.receiver_bloodtype',
                'latest_need.organ_needed_id',
                'latest_need.organ_needed',
                'latest_need.urgency_level',
                'latest_need.status',
                'latest_need.date_requested'
            )
            ->orderByDesc('latest_need.organ_needed_id')
            ->get();

        return view('dashboard.admin-recipients', compact('recipients'));
    }

    // ✅ Complete is clicked using organ_needed_id
    public function completeRecipient($organ_needed_id)
    {
        $need = DB::table('organneeded')
            ->where('organ_needed_id', $organ_needed_id)
            ->first();

        if (!$need) {
            return redirect()->back()->with('error', 'Organ needed record not found.');
        }

        // Insert into organreceived
        DB::table('organreceived')->insert([
            'receiver_id'           => $need->receiver_id,
            'organ_received'        => $need->organ_needed,
            'date_received'         => now()->toDateString(),
            'organreceived_remark'  => 'complete',
        ]);

        // Update status (so it disappears from list)
        DB::table('organneeded')
            ->where('organ_needed_id', $organ_needed_id)
            ->update(['status' => 'Completed']);

        return redirect()->back()->with('success', 'Recipient marked as complete.');
    }
}

