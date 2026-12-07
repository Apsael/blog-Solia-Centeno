<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/models/Conference.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { http_response_code(400); echo 'Solicitud inválida.'; exit; }

try {
    $event = Conference::findById($id);
} catch (Throwable $e) {
    http_response_code(500); echo 'Error.'; exit;
}
if (!$event || (int)$event['is_visible'] !== 1) { http_response_code(404); echo 'Evento no encontrado.'; exit; }

function ics_escape(string $text): string {
    $text = str_replace(["\\", ";", ",", "\r\n", "\n", "\r"], ["\\\\", "\\;", "\\,", "\\n", "\\n", "\\n"], $text);
    return $text;
}

$title = (string)$event['title'];
$desc = trim((string)($event['description'] ?? ''));
$location = trim((string)($event['location'] ?? ''));
$start = $event['event_date'];
$end = $event['event_end_date'] ?: $event['event_date'];
$uid = 'solia-conference-' . $event['id'] . '@soliacenteno.com';
$dtstamp = gmdate('Ymd\THis\Z');
$dtstart = date('Ymd', strtotime($start));
$dtend = date('Ymd', strtotime($end . ' +1 day')); // all-day end is exclusive
$url = 'https://soliacenteno.com/conferencias';

$lines = [
    'BEGIN:VCALENDAR',
    'VERSION:2.0',
    'PRODID:-//Solia Centeno//Conferencias//ES',
    'CALSCALE:GREGORIAN',
    'METHOD:PUBLISH',
    'BEGIN:VEVENT',
    'UID:' . ics_escape($uid),
    'DTSTAMP:' . $dtstamp,
    'DTSTART;VALUE=DATE:' . $dtstart,
    'DTEND;VALUE=DATE:' . $dtend,
    'SUMMARY:' . ics_escape($title),
    'DESCRIPTION:' . ics_escape($desc . ($desc ? "\n\n" : '') . 'Más información: ' . $url),
    'LOCATION:' . ics_escape($location),
    'URL:' . ics_escape($url),
    'END:VEVENT',
    'END:VCALENDAR',
];

$ics = implode("\r\n", $lines) . "\r\n";
$filename = 'evento-solia-' . preg_replace('/[^a-z0-9\-]+/i', '-', strtolower($title));
$filename = trim($filename, '-') ?: 'evento-solia';

header('Content-Type: text/calendar; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '.ics"');
header('Cache-Control: no-store, no-cache, must-revalidate');
echo $ics;
