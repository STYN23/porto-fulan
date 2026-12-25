<?php
/**
 * Helper functions untuk keamanan, formatting, ikon SVG, dan manajemen pesan.
 */

/**
 * Mulai session hanya saat benar-benar dibutuhkan (mis. CSRF token).
 */
function ensure_session(): void
{
    if (session_status() !== PHP_SESSION_NONE) {
        return;
    }

    $currentSavePath = session_save_path();
    $fallbackSessionDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'sessions';
    if ($currentSavePath === '' || !is_dir($currentSavePath) || !is_writable($currentSavePath)) {
        if (!is_dir($fallbackSessionDir) && is_writable(dirname(__DIR__))) {
            @mkdir($fallbackSessionDir, 0755, true);
        }
        if (is_dir($fallbackSessionDir) && is_writable($fallbackSessionDir)) {
            session_save_path($fallbackSessionDir);
        } else {
            $tmpSessionDir = rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'sessions';
            if (!is_dir($tmpSessionDir)) {
                @mkdir($tmpSessionDir, 0700, true);
            }
            if (is_dir($tmpSessionDir) && is_writable($tmpSessionDir)) {
                session_save_path($tmpSessionDir);
            }
        }
    }
    session_start();
}

/**
 * Escaping HTML untuk mencegah XSS.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Ambil atau buat CSRF token di session.
 */
function csrf_token(): string
{
    ensure_session();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verifikasi CSRF token secara constant-time.
 */
function verify_csrf(?string $token): bool
{
    ensure_session();
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Ambil inisial nama (maksimal 2 huruf).
 */
function get_initials(string $name): string
{
    $parts = preg_split('/\s+/', trim($name)) ?: [];
    $initials = '';
    foreach (array_slice($parts, 0, 2) as $part) {
        $initials .= mb_strtoupper(mb_substr($part, 0, 1));
    }
    return $initials ?: 'IS';
}

/**
 * Render ikon SVG bersih tanpa dependency eksternal.
 */
function icon_svg(string $name, string $class = 'icon'): string
{
    $icons = [
        'diagram' => '<svg class="' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="6" height="6" rx="1.5"/><rect x="15" y="3" width="6" height="6" rx="1.5"/><rect x="9" y="15" width="6" height="6" rx="1.5"/><path d="M9 6h6"/><path d="M6 9v3a2 2 0 0 0 2 2h4"/><path d="M18 9v3a2 2 0 0 1-2 2h-4"/><path d="M12 14v1"/></svg>',
        'layers' => '<svg class="' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 12 12 17 22 12"/><polyline points="2 17 12 22 22 17"/></svg>',
        'database' => '<svg class="' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg>',
        'shield' => '<svg class="' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>',
        'mail' => '<svg class="' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>',
        'phone' => '<svg class="' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>',
        'terminal' => '<svg class="' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="4 17 10 11 4 5"/><line x1="12" y1="19" x2="20" y2="19"/></svg>',
        'printer' => '<svg class="' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>',
        'arrow-up-right' => '<svg class="' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>',
        'sun' => '<svg class="' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>',
        'moon' => '<svg class="' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>',
        'check' => '<svg class="' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>',
        'graduation' => '<svg class="' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>',
        'briefcase' => '<svg class="' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>',
        'award' => '<svg class="' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>',
    ];

    return $icons[$name] ?? '';
}

/**
 * Render logo SVG aplikasi teknis (Burp Suite, Nmap, SQLMap, phpMyAdmin, dll).
 */
function tool_logo_svg(string $slug): string
{
    $logos = [
        'phpmyadmin' => '<svg viewBox="0 0 32 32" fill="none" aria-hidden="true"><rect x="3" y="5" width="26" height="22" rx="5" fill="#F59E0B" fill-opacity="0.16" stroke="#F59E0B" stroke-width="1.6"/><ellipse cx="13" cy="12" rx="6" ry="2.5" stroke="#38BDF8" stroke-width="1.6"/><path d="M7 12v8c0 1.38 2.69 2.5 6 2.5s6-1.12 6-2.5v-8" stroke="#38BDF8" stroke-width="1.6"/><path d="M19.5 14.5c2.2-1.8 5-1.2 6 1.2-.8 2.4-3.3 3.4-5.5 2.8" stroke="#F59E0B" stroke-width="1.6" stroke-linecap="round"/><circle cx="23.5" cy="14.8" r="0.9" fill="#F59E0B"/></svg>',
        'drawio' => '<svg viewBox="0 0 32 32" fill="none" aria-hidden="true"><rect x="11" y="4" width="10" height="7" rx="2" fill="#F97316" fill-opacity="0.2" stroke="#F97316" stroke-width="1.7"/><rect x="4" y="21" width="9" height="7" rx="2" fill="#F97316" fill-opacity="0.2" stroke="#F97316" stroke-width="1.7"/><rect x="19" y="21" width="9" height="7" rx="2" fill="#F97316" fill-opacity="0.2" stroke="#F97316" stroke-width="1.7"/><path d="M16 11v4m0 0H8.5v6m7.5-6h7.5v6" stroke="#FB923C" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'excel' => '<svg viewBox="0 0 32 32" fill="none" aria-hidden="true"><rect x="11" y="5" width="16" height="22" rx="2.5" fill="#10B981" fill-opacity="0.14" stroke="#10B981" stroke-width="1.6"/><path d="M18 11h6M18 16h6M18 21h6" stroke="#34D399" stroke-width="1.5" stroke-linecap="round"/><rect x="4" y="8" width="14" height="16" rx="2.5" fill="#059669" stroke="#34D399" stroke-width="1.5"/><path d="M8.5 12.5 13.5 19.5M13.5 12.5l-5 7" stroke="#FFFFFF" stroke-width="1.9" stroke-linecap="round"/></svg>',
        'kalilinux' => '<svg viewBox="0 0 32 32" fill="none" aria-hidden="true"><path d="M16 4 27 8.5v7.8c0 6.2-4.6 10.6-11 12.7C9.6 26.9 5 22.5 5 16.3V8.5L16 4Z" fill="#0EA5E9" fill-opacity="0.16" stroke="#38BDF8" stroke-width="1.6"/><path d="M9.5 18.5c3.2-4.2 7.5-6.6 13-7.3-2.4 2.4-4 4.4-5.2 6.6 1.8-.3 3.4-.2 4.8.4-3.3 1.4-6.3 3.1-9.4 5.4l1-3.2c-1.4-.3-2.8-.9-4.2-1.9Z" fill="#38BDF8"/></svg>',
        'burpsuite' => '<svg viewBox="0 0 32 32" fill="none" aria-hidden="true"><rect x="4" y="4" width="24" height="24" rx="6" fill="#FF6633" fill-opacity="0.16" stroke="#FF6633" stroke-width="1.6"/><path d="M16 7v5l-4.5 3.5h5v5l4.5-3.5h-5" stroke="#FF6633" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M16 20v5" stroke="#FF6633" stroke-width="2" stroke-linecap="round"/></svg>',
        'nmap' => '<svg viewBox="0 0 32 32" fill="none" aria-hidden="true"><path d="M4.5 16C7.5 10.6 11.4 8 16 8s8.5 2.6 11.5 8c-3 5.4-6.9 8-11.5 8s-8.5-2.6-11.5-8Z" fill="#38BDF8" fill-opacity="0.14" stroke="#38BDF8" stroke-width="1.6"/><circle cx="16" cy="16" r="4.5" stroke="#22D3EE" stroke-width="1.6"/><circle cx="16" cy="16" r="1.8" fill="#38BDF8"/><path d="M16 5v3M16 24v3M27 16h2M3 16h2" stroke="#38BDF8" stroke-width="1.5" stroke-linecap="round"/></svg>',
        'sqlmap' => '<svg viewBox="0 0 32 32" fill="none" aria-hidden="true"><rect x="4" y="5" width="24" height="22" rx="4" fill="#EF4444" fill-opacity="0.14" stroke="#F87171" stroke-width="1.6"/><path d="M9 12.5 13 16l-4 3.5" stroke="#FB7185" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/><path d="M15.5 19.5h7.5" stroke="#FBBF24" stroke-width="1.9" stroke-linecap="round"/><path d="M16 9.5h7" stroke="#94A3B8" stroke-width="1.5" stroke-linecap="round"/></svg>',
        'webdev' => '<svg viewBox="0 0 32 32" fill="none" aria-hidden="true"><rect x="4" y="5" width="24" height="22" rx="5" fill="#818CF8" fill-opacity="0.16" stroke="#818CF8" stroke-width="1.6"/><path d="M11.5 12 7.5 16l4 4M20.5 12l4 4-4 4M17.5 10.5l-3 11" stroke="#A5B4FC" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'figma' => '<svg viewBox="0 0 32 32" fill="none" aria-hidden="true"><path d="M12.5 5h3.5v7h-3.5a3.5 3.5 0 1 1 0-7Z" fill="#F24E1E"/><path d="M16 5h3.5a3.5 3.5 0 1 1 0 7H16V5Z" fill="#FF7262"/><path d="M16 12h3.5a3.5 3.5 0 1 1 0 7H16v-7Z" fill="#1ABCFE"/><path d="M12.5 12H16v7h-3.5a3.5 3.5 0 1 1 0-7Z" fill="#A259FF"/><path d="M12.5 19H16v3.5a3.5 3.5 0 1 1-3.5-3.5Z" fill="#0ACF83"/></svg>',
    ];

    return $logos[$slug] ?? icon_svg('layers', 'tool-svg-fallback');
}

/**
 * Path file penyimpanan pesan kontak (JSON).
 */
function messages_storage_path(): string
{
    return dirname(__DIR__) . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'messages.json';
}

/**
 * Baca semua pesan dari storage/messages.json.
 */
function load_messages(): array
{
    $file = messages_storage_path();
    if (!is_file($file)) {
        return [];
    }
    $raw = file_get_contents($file);
    $decoded = json_decode($raw ?: '[]', true);
    return is_array($decoded) ? $decoded : [];
}

/**
 * Simpan pesan baru secara aman ke storage/messages.json.
 */
function save_message(array $entry): bool
{
    $file = messages_storage_path();
    $dir = dirname($file);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    $messages = load_messages();
    array_unshift($messages, $entry);

    return file_put_contents(
        $file,
        json_encode($messages, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
        LOCK_EX
    ) !== false;
}
