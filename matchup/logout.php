<?php
/* logout.php - Ends the session. Works only from the Log out button (POST). */
require_once __DIR__ . '/includes/functions.php';

if (form_was_sent()) {
    log_out();
    set_flash('You are logged out.');
}
redirect('index.php');
