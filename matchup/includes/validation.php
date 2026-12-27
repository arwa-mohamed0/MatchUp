<?php
/*
 * validation.php
 * Server-side checks. The same rules are in js/validation.js for the browser.
 * JavaScript can be switched off, so the server always checks again.
 * Every function returns an error message, or '' when the value is fine.
 */
const NAME_PATTERN     = '/^\p{L}[\p{L} \'\-]{2,59}$/uD';
const EMAIL_PATTERN    = '/^[A-Za-z0-9._%+\-]+@[A-Za-z0-9\-]+(\.[A-Za-z0-9\-]+)*\.[A-Za-z]{2,}$/D';
const PASSWORD_PATTERN = '/^(?=.*[A-Za-z])(?=.*[0-9]).{8,64}$/D';
const DATE_PATTERN     = '/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/D';
const CITY_PATTERN     = '/^\p{L}[\p{L} \'\-]{1,49}$/uD';
const MINIMUM_AGE      = 18;
const MAXIMUM_BIO      = 300;

function check_name(string $name): string
{
    return preg_match(NAME_PATTERN, $name) ? '' : 'Enter your full name using letters only (3 to 60).';
}

function check_email(string $email): string
{
    if (strlen($email) > 120 || !preg_match(EMAIL_PATTERN, $email)) {
        return 'Enter an email like name@example.com.';
    }
    return '';
}

function check_password(string $password): string
{
    return preg_match(PASSWORD_PATTERN, $password) ? '' : 'Use 8 to 64 characters with at least one letter and one number.';
}

function check_birth_date(string $date): string
{
    if (!preg_match(DATE_PATTERN, $date, $part) || !checkdate((int) $part[2], (int) $part[3], (int) $part[1])) {
        return 'Enter your full date of birth, like 2006-04-25.';
    }
    if ($date > date('Y-m-d') || (int) $part[1] < 1920) {
        return 'Check the year of your date of birth.';
    }
    if (age_from($date) < MINIMUM_AGE) {
        return 'You must be ' . MINIMUM_AGE . ' or older to join MatchUp.';
    }
    return '';
}

function check_goal(string $goal): string
{
    return array_key_exists($goal, GOALS) ? '' : 'Choose what you are looking for.';
}

function check_city(string $city): string
{
    return $city === '' || preg_match(CITY_PATTERN, $city) ? '' : 'Use letters only for the city (2 to 50).';
}

function check_bio(string $bio): string
{
    return mb_strlen($bio) <= MAXIMUM_BIO ? '' : 'Keep this under ' . MAXIMUM_BIO . ' characters.';
}

/* Every chosen interest must exist in the database. */
function check_interests(array $ids): string
{
    if (count($ids) === 0) {
        return 'Choose at least one interest.';
    }
    $known = array_column(get_interests(), 'id');
    return array_diff($ids, $known) ? 'Choose interests from the list.' : '';
}
