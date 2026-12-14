<?php

return [
    // The agency stays constant on every application; the advisor never types it.
    'agency_name' => env('TRUCKSIDE_AGENCY_NAME', 'TRUCKSIDE INSURANCE AGENCY LLC'),

    // Datos de contacto que salen en PDFs, correos y pie de pagina.
    // Completar en el .env (los valores por defecto son marcadores).
    'agency_phone' => env('TRUCKSIDE_AGENCY_PHONE', ''),
    'agency_phone_tel' => env('TRUCKSIDE_AGENCY_PHONE_TEL', ''),
    'agency_email' => env('TRUCKSIDE_AGENCY_EMAIL', 'info@trucksideinsurance.com'),
    // Solo digitos con codigo de pais, ej. 17135551234. Vacio = no se muestra el boton de WhatsApp.
    'agency_whatsapp' => env('TRUCKSIDE_AGENCY_WHATSAPP', ''),
    'agency_address' => env('TRUCKSIDE_AGENCY_ADDRESS', ''),
    'agency_website' => env('TRUCKSIDE_AGENCY_WEBSITE', 'https://trucksideinsurance.com'),

    // Lineas listas para imprimir: omiten lo que este vacio (ej. telefono aun sin definir).
    'agency_contact' => implode(' · ', array_filter([env('TRUCKSIDE_AGENCY_PHONE', ''), env('TRUCKSIDE_AGENCY_EMAIL', 'info@trucksideinsurance.com')])),
    'agency_footer' => implode(' · ', array_filter([env('TRUCKSIDE_AGENCY_PHONE', ''), env('TRUCKSIDE_AGENCY_EMAIL', 'info@trucksideinsurance.com'), env('TRUCKSIDE_AGENCY_ADDRESS', ''), env('TRUCKSIDE_AGENCY_WEBSITE', 'https://trucksideinsurance.com')])),

    // The client's application link.
    'link_days' => (int) env('TRUCKSIDE_LINK_DAYS', 30),           // how long a link works before it expires
    'link_pin' => (bool) env('TRUCKSIDE_LINK_PIN', true),          // ask for a PIN before showing driver data
    'pin_attempts' => (int) env('TRUCKSIDE_PIN_ATTEMPTS', 5),      // wrong PINs allowed ...
    'pin_decay_minutes' => (int) env('TRUCKSIDE_PIN_DECAY', 15),   // ... per this many minutes

    // Legal representative countersignature printed on every generated PDF.
    // Drop the signature image at public/{representative_signature}; if it is
    // missing the PDF still prints the name/title over a blank signature line.
    'representative_name' => env('TRUCKSIDE_REP_NAME', ''),
    'representative_title' => env('TRUCKSIDE_REP_TITLE', 'Authorized Legal Representative'),
    'representative_signature' => env('TRUCKSIDE_REP_SIGNATURE', 'images/brand/representative-signature.png'),
];
