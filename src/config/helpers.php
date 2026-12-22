<?php
declare(strict_types=1);

/** Échappe un texte pour l'afficher dans une page. */
function e(string|int|float|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** Paramètre d'URL. Une valeur inattendue, comme un tableau, compte pour une valeur vide. */
function query(string $key): string
{
    return is_string($_GET[$key] ?? null) ? trim($_GET[$key]) : '';
}

/** Champ de formulaire, avec la même règle. */
function posted(string $key): string
{
    return is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
}

/** Identifiants cochés dans un formulaire. */
function posted_ids(string $key): array
{
    $values = is_array($_POST[$key] ?? null) ? array_filter($_POST[$key], 'is_string') : [];
    return array_values(array_unique(array_filter(array_map('intval', $values))));
}

/** Bouton qui modifie des données : toujours en POST, toujours avec le jeton. */
function post_button(string $url, string $label, array $fields = [], string $class = 'btn', string $confirm = ''): string
{
    $inputs = csrf_field();
    foreach ($fields as $name => $value) {
        $inputs .= '<input type="hidden" name="' . e($name) . '" value="' . e($value) . '">';
    }
    $ask = $confirm === '' ? '' : ' data-confirm="' . e($confirm) . '"';
    return '<form method="post" action="' . e($url) . '" class="inline"' . $ask . '>' . $inputs
        . '<button class="' . e($class) . '">' . e($label) . '</button></form>';
}

/** Message affiché une seule fois, sur la prochaine page. */
function flash(string $type, string $text): void
{
    $_SESSION['flash'] = compact('type', 'text');
}

function plural(int $count, string $word): string
{
    return "$count $word" . ($count > 1 ? 's' : '');
}

function rating(string|float|int|null $average): string
{
    return (float) $average > 0 ? '★ ' . number_format((float) $average, 1, ',') : 'Pas encore noté';
}

function format_date(?string $date): string
{
    return $date === null ? '' : date('d/m/Y', strtotime($date));
}

function time_ago(string $date): string
{
    $seconds = max(0, time() - strtotime($date));
    foreach ([31536000 => 'an', 2592000 => 'mois', 86400 => 'jour', 3600 => 'heure', 60 => 'minute'] as $length => $unit) {
        $count = intdiv($seconds, $length);
        if ($count > 0) {
            return "il y a $count $unit" . ($count > 1 && $unit !== 'mois' ? 's' : '');
        }
    }
    return 'à l’instant';
}

/** Découpe « Drame, Science-fiction » en étiquettes. */
function tags(?string $list): array
{
    return array_values(array_filter(array_map('trim', explode(',', $list ?? ''))));
}

/** Années avant notre ère comprises : l'Odyssée date de -800. */
function format_year(int $year): string
{
    return $year < 0 ? abs($year) . ' av. J.-C.' : (string) $year;
}
