<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\Receiver;
use App\Models\ReceiverMedicalInfo;
use App\Models\OrganNeeded;

class RecipientFormController extends Controller
{
    public function store(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            // Step 1
            'receiver_fullname'      => 'required|string|max:255',
            'receiver_age'           => 'required|integer|min:1',
            'receiver_dateofbirth'   => 'required|date',
            'receiver_sex'           => 'required|string|max:50',
            'receiver_address'       => 'required|string|max:255',
            'receiver_contactno'     => 'required|string|max:50',
            'receiver_email'         => 'required|email|max:255',

            // Step 2
            'receiver_bloodtype'      => 'required|string|max:10',
            'receiver_height'         => 'required|string|max:50',
            'receiver_weight'         => 'required|string|max:50',
            'receiver_healthstatus'   => 'required|string|max:255',
            'receiver_lastcheckupdate'=> 'required|date',
            'receiver_bloodpressure'  => 'required|string|max:50',

            // Step 3
            'organ_needed'     => 'required|string|max:255',
            'date_requested'   => 'required|date',
            'urgency_level'    => 'required|in:Low,Medium,High',
        ]);

        // ✅ Prevent spoofing + ensure same user always maps to same receiver row
        $data['receiver_email'] = $user->email;

        DB::transaction(function () use ($data) {

            // 1) Receiver (ONE ROW PER EMAIL) ✅ stays same receiver_id
            $receiver = Receiver::updateOrCreate(
                ['receiver_email' => $data['receiver_email']], // find by email
                [
                    'receiver_fullname'    => $data['receiver_fullname'],
                    'receiver_age'         => $data['receiver_age'],
                    'receiver_dateofbirth' => $data['receiver_dateofbirth'],
                    'receiver_sex'         => $data['receiver_sex'],
                    'receiver_address'     => $data['receiver_address'],
                    'receiver_contactno'   => $data['receiver_contactno'],
                    'receiver_email'       => $data['receiver_email'],
                ]
            );

            // 2) Receiver Medical Info
            // OPTION A (adds a new medical row each submission) ✅ "added"
            ReceiverMedicalInfo::create([
                'receiver_id'             => $receiver->receiver_id,
                'receiver_bloodtype'      => $data['receiver_bloodtype'],
                'receiver_height'         => $data['receiver_height'],
                'receiver_weight'         => $data['receiver_weight'],
                'receiver_healthstatus'   => $data['receiver_healthstatus'],
                'receiver_lastcheckupdate'=> $data['receiver_lastcheckupdate'],
                'receiver_bloodpressure'  => $data['receiver_bloodpressure'],
            ]);

            // ✅ If you prefer ONLY 1 medical row per receiver (latest overwrites),
            // replace the create() above with this updateOrCreate():
            /*
            ReceiverMedicalInfo::updateOrCreate(
                ['receiver_id' => $receiver->receiver_id],
                [
                    'receiver_bloodtype'      => $data['receiver_bloodtype'],
                    'receiver_height'         => $data['receiver_height'],
                    'receiver_weight'         => $data['receiver_weight'],
                    'receiver_healthstatus'   => $data['receiver_healthstatus'],
                    'receiver_lastcheckupdate'=> $data['receiver_lastcheckupdate'],
                    'receiver_bloodpressure'  => $data['receiver_bloodpressure'],
                ]
            );
            */

            // 3) Organ Needed (MANY ROWS PER RECEIVER) ✅ always add new request
            OrganNeeded::create([
                'receiver_id'    => $receiver->receiver_id,
                'organ_needed'   => $data['organ_needed'],
                'date_requested' => $data['date_requested'],
                'urgency_level'  => $data['urgency_level'],
                'status'         => 'Waiting',
            ]);
        });

        return redirect()->route('recipient.submitted');
    }
}
