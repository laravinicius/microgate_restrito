<?php
declare(strict_types=1);

function normalize_path_segment(string $path): string
{
    $trimmed = trim($path);
    if ($trimmed === '') {
        return '/';
    }

    return '/' . ltrim($trimmed, '/');
}

function route_url(string $path = ''): string
{
    return normalize_path_segment($path);
}

function asset_url(string $path, bool $versioned = false): string
{
    $url = normalize_path_segment($path);
    if (!$versioned) {
        return $url;
    }

    $file = dirname(__DIR__, 2) . $url;
    $version = is_file($file) ? filemtime($file) : false;
    return $version === false ? $url : $url . '?v=' . $version;
}

function action_url(string $path): string
{
    return normalize_path_segment('app/actions/' . ltrim($path, '/'));
}

function debug_url(string $path): string
{
    return normalize_path_segment('app/support/debug/' . ltrim($path, '/'));
}
