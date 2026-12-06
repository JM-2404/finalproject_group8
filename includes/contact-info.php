<?php
/**
 * CONTACT DETAILS
 * Shown in the footer and on the About page. Change them here only.
 *
 * The phone number is deliberately NOT a working number (prototype).
 * CONTACT_PHONE_LINK is the same number without spaces, for tel: links.
 */
// define() creates a constant; the check stops it being defined twice.
if (!defined('CONTACT_EMAIL')) {
    define('CONTACT_EMAIL', 'accessablegh@gmail.com');
    define('CONTACT_PHONE', '+233 30 000 0000');
    define('CONTACT_PHONE_LINK', '+233300000000');
    define('CONTACT_LOCATION', 'Accra, Ghana');
}
