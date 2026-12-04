<?php

return [
    // The agency stays constant on every application; the advisor never types it.
    'agency_name' => env('TRUCKSIDE_AGENCY_NAME', 'TRUCKSIDE INSURANCE AGENCY'),

    // Datos de contacto que salen en PDFs, correos y pie de pagina.
    // Completar en el .env (los valores por defecto son marcadores).
    'agency_phone' => env('TRUCKSIDE_AGENCY_PHONE', '[YOUR PHONE]'),
    'agency_phone_tel' => env('TRUCKSIDE_AGENCY_PHONE_TEL', ''),
    'agency_email' => env('TRUCKSIDE_AGENCY_EMAIL', 'support@example.com'),
    'agency_address' => env('TRUCKSIDE_AGENCY_ADDRESS', '[YOUR ADDRESS]'),
    'agency_website' => env('TRUCKSIDE_AGENCY_WEBSITE', 'https://truckside.example'),

    // Legal representative countersignature printed on every generated PDF.
    // Drop the signature image at public/{representative_signature}; if it is
    // missing the PDF still prints the name/title over a blank signature line.
    'representative_name' => env('TRUCKSIDE_REP_NAME', '[REPRESENTATIVE NAME]'),
    'representative_title' => env('TRUCKSIDE_REP_TITLE', 'Authorized Legal Representative'),
    'representative_signature' => env('TRUCKSIDE_REP_SIGNATURE', 'images/brand/representative-signature.png'),
];
