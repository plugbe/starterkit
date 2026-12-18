<?php

/**
 * Form definitions for plug-forms (site/plugins/plug-forms, see its README and AGENT.md).
 * Every form is posted to the fixed route `/forms/<name>`.
 */
return [
    'contact' => [
        'fields' => [
            'voornaam' => [
                'label'     => 'voornaam',
                'rules'     => ['required'],
                'maxLength' => 100,
                'message'   => 'error-voornaam',
            ],
            'naam' => [
                'label'     => 'naam',
                'rules'     => ['required'],
                'maxLength' => 100,
                'message'   => 'error-naam',
            ],
            'email' => [
                'label'   => 'e-mailadres',
                'rules'   => ['required', 'email'],
                'message' => 'error-email',
            ],
            'message' => [
                'label'     => 'boodschap',
                'rules'     => ['required'],
                'maxLength' => 5000,
                'messages'  => ['required' => 'error-message'],
            ],
            // GDPR: explicit consent is required
            'policy' => [
                'label'   => 'privacy-policy',
                'rules'   => ['required'],
                'message' => 'error-policy',
            ],
        ],
        'email' => [
            // 'to' => '', // client inbox; defaults to plug.forms.to
            'subject' => 'Boodschap van het contactformulier',
        ],
        'message' => 'form-success',
        // 'redirect' => 'contact/bedankt', // page ID of a thank-you page
    ],
];
