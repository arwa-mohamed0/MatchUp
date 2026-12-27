<?php
/* GET api/interests.php   ->  XML list of all interests, used by the Explore page */
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/queries.php';

header('Content-Type: application/xml; charset=utf-8');

$xml = new DOMDocument('1.0', 'UTF-8');
$xml->formatOutput = true;
$root = $xml->appendChild($xml->createElement('interests'));

foreach (get_interests() as $row) {
    $interest = $root->appendChild($xml->createElement('interest'));
    $interest->setAttribute('id', (string) $row['id']);
    foreach (['name', 'category', 'members'] as $field) {
        // createTextNode escapes characters such as & for us
        $interest->appendChild($xml->createElement($field))
                 ->appendChild($xml->createTextNode((string) $row[$field]));
    }
}

echo $xml->saveXML();
