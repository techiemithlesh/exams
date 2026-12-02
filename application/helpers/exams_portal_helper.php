<?php
defined('BASEPATH') or exit('No direct script access allowed');

// Exams build: small formatting helpers for the redesigned student screens.

if (!function_exists('exams_when')) {
    /** "Today, 2:00 PM", "Tomorrow, 9:30 AM" or "Thu, 3 Dec, 10:00 AM". Pass $withTime = false for date only. */
    function exams_when($ts, $withTime = true)
    {
        if (!$ts) {
            return '';
        }
        $day = date('Y-m-d', $ts);
        if ($day === date('Y-m-d')) {
            $label = 'Today';
        } elseif ($day === date('Y-m-d', strtotime('+1 day'))) {
            $label = 'Tomorrow';
        } else {
            $label = date('D, j M', $ts) . (date('Y', $ts) !== date('Y') ? ' ' . date('Y', $ts) : '');
        }
        return $withTime ? $label . ', ' . date('g:i A', $ts) : $label;
    }
}

if (!function_exists('exams_session_label')) {
    /** "2026-2027" -> "2026–27" */
    function exams_session_label($year)
    {
        if (preg_match('/^(\d{4})\s*-\s*\d{2}(\d{2})$/', trim((string) $year), $m)) {
            return $m[1] . '–' . $m[2];
        }
        return (string) $year;
    }
}

if (!function_exists('exams_icon')) {
    /** Inline SVG icons (Lucide, ISC licence) used by the redesigned screens. */
    function exams_icon($name, $size = 20)
    {
        $p = array(
            'home' => '<path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/><path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>',
            'bell' => '<path d="M10.268 21a2 2 0 0 0 3.464 0"/><path d="M3.262 15.326A1 1 0 0 0 4 17h16a1 1 0 0 0 .74-1.673C19.41 13.956 18 12.499 18 8A6 6 0 0 0 6 8c0 4.499-1.411 5.956-2.738 7.326"/>',
            'calendar' => '<path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/>',
            'sun' => '<circle cx="12" cy="12" r="4"/><path d="M12 3v1"/><path d="M12 20v1"/><path d="M3 12h1"/><path d="M20 12h1"/><path d="m18.364 5.636-.707.707"/><path d="m6.343 17.657-.707.707"/><path d="m5.636 5.636.707.707"/><path d="m17.657 17.657.707.707"/>',
            'moon' => '<path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>',
            'power' => '<path d="M12 2v10"/><path d="M18.4 6.6a9 9 0 1 1-12.77.04"/>',
            'monitor' => '<path d="m9 10 2 2 4-4"/><rect width="20" height="14" x="2" y="3" rx="2"/><path d="M12 17v4"/><path d="M8 21h8"/>',
            'radio' => '<path d="M4.9 19.1C1 15.2 1 8.8 4.9 4.9"/><path d="M7.8 16.2c-2.3-2.3-2.3-6.1 0-8.5"/><circle cx="12" cy="12" r="2"/><path d="M16.2 7.8c2.3 2.3 2.3 6.1 0 8.5"/><path d="M19.1 4.9C23 8.8 23 15.1 19.1 19"/>',
            'upload' => '<path d="M12 3v12"/><path d="m17 8-5-5-5 5"/><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>',
            'chart' => '<path d="M3 3v16a2 2 0 0 0 2 2h16"/><path d="m19 9-5 5-4-4-3 3"/>',
        );
        $body = isset($p[$name]) ? $p[$name] : '';
        return '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $body . '</svg>';
    }
}
