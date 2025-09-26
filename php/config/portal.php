<?php

return [
    'registration_expiry_hours' => 5 * 24,

    'pagination' => [
        'per_page' => 20,
    ],

    'participants' => [
        'ace' => [
            'ace_pha' => 'Physical abuse',
            'ace_ema' => 'Emotional abuse',
            'ace_sea' => 'Sexual abuse',
            'ace_phn' => 'Physical neglect',
            'ace_emn' => 'Emotional neglect',
            'ace_hmi' => 'Household mental illness',
            'ace_inr' => 'Incarcerated relative',
            'ace_hsm' => 'Household substance abuse',
            'ace_hda' => 'Household domestic abuse',
            'ace_paa' => 'Parental abandonment',
        ],

        'behaviours' => [
            'behaviour_asb' => 'ASB / Offending ',
            'behaviour_truanting' => 'Truanting / Attendance concerns',
            'behaviour_risk_taking' => 'Risk taking',
            'behaviour_exclusion' => 'School exclusion',
            'behaviour_defiance' => 'General defiance',
            'behaviour_bullying' => 'Bullying (perpetrator)',
            'behaviour_anger' => 'Anger / Aggression',
            'behaviour_peer_concerns' => 'Peer concerns',
        ],

        'vulnerabilities' => [
            'vuln_lse' => 'Low self-esteem',
            'vuln_lic' => 'Low in confidence',
            'vuln_por' => 'Poor relationships',
            'vuln_lsb' => 'Low sense of belonging',
            'vuln_hia' => 'High anxiety',
            'vuln_nef' => 'Negative feelings / Low in optimism',
            'vuln_bul' => 'Bullying (victim)',
            'vuln_seh' => 'Self harm',
            'vuln_his' => 'High stress',
            'vuln_ber' => 'Bereavement / Grief',
            'vuln_pec' => 'Peer concerns',
        ],

        'outcomes' => [
            'outcome_behaviour' => 'Improvement in behaviour',
            'outcome_attitude' => 'Improvement in attitude',
            'outcome_attendance' => 'Improvement in attendance',
            'outcome_self_esteem' => 'Improvement in self-esteem / self-worth',
            'outcome_confidence' => 'Improvement in confidence',
            'outcome_positivity' => 'Improvement in positivity',
        ],
    ],
];
