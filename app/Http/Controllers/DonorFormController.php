<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\Donor;
use App\Models\DonorMedicalInfo;
use App\Models\Hospital;
use App\Models\Doctor;
use App\Models\OrganDonated;

class DonorFormController extends Controller
{
    public function store(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            // donors table
            'donor_fullname'     => 'required|string|max:255',
            'donor_age'          => 'required|integer|min:1|max:150',
            'donor_sex'          => 'required|string|max:50',
            'donor_address'      => 'required|string|max:255',
            'donor_contactno'    => 'required|string|max:30',
            'donor_dateofbirth'  => 'required|date',
            'donor_email'        => 'required|email|max:255',

            // donormedicalinfo table
            'donor_bloodtype'       => 'required|string|max:10',
            'donor_height'          => 'required|string|max:30',
            'donor_weight'          => 'required|string|max:30',
            'donor_healthstatus'    => 'required|string|max:255',
            'donor_bloodpressure'   => 'required|string|max:30',
            'donor_lastcheckupdate' => 'required|date',

            // hospitals table
            'hospital_name'     => 'required|string|max:255',
            'hospital_address'  => 'required|string|max:255',
            'hospital_contact'  => 'required|string|max:50',

            // doctors table
            'doctor_name'   => 'required|string|max:255',
            'department'    => 'required|string|max:255',

            // organdonated table
            'organ_donated'     => 'required|string|max:255',
            'date_donation'     => 'required|date',
        ]);

        // ✅ always lock donor_email to logged-in user
        $data['donor_email'] = $user->email;

        DB::transaction(function () use ($data) {

            // 1) Donor (ONE row per email)
            $donor = Donor::updateOrCreate(
                ['donor_email' => $data['donor_email']],
                [
                    'donor_fullname'    => $data['donor_fullname'],
                    'donor_age'         => $data['donor_age'],
                    'donor_dateofbirth' => $data['donor_dateofbirth'],
                    'donor_sex'         => $data['donor_sex'],
                    'donor_address'     => $data['donor_address'],
                    'donor_contactno'   => $data['donor_contactno'],
                    'donor_email'       => $data['donor_email'],
                ]
            );

            // ✅ 2) Donor Medical Info (MANY rows per donor; no overwrite)
            DonorMedicalInfo::create([
                'donor_id'             => $donor->donor_id,
                'donor_bloodtype'       => $data['donor_bloodtype'],
                'donor_height'          => $data['donor_height'],
                'donor_weight'          => $data['donor_weight'],
                'donor_healthstatus'    => $data['donor_healthstatus'],
                'donor_lastcheckupdate' => $data['donor_lastcheckupdate'],
                'donor_bloodpressure'   => $data['donor_bloodpressure'],
            ]);

            // 3) Hospital
            $hospital = Hospital::firstOrCreate(
                ['hospital_name' => $data['hospital_name']],
                [
                    'hospital_address' => $data['hospital_address'],
                    'hospital_contact' => $data['hospital_contact'],
                ]
            );

            // 4) Doctor
            $doctor = Doctor::firstOrCreate(
                [
                    'hospital_id' => $hospital->hospital_id,
                    'doctor_name' => $data['doctor_name'],
                ],
                ['department' => $data['department']]
            );

            // 5) Organ Donated (MANY rows per donor)
            OrganDonated::create([
                'donor_id'      => $donor->donor_id,
                'doctor_id'     => $doctor->doctor_id,
                'organ_donated' => $data['organ_donated'],
                'date_donation' => $data['date_donation'],
            ]);
        });

        return redirect()->route('donor.submitted');
    }
}
