<?php

/**
 * Événements (post type « event ») : dates de la fiche dans le répéteur ACF « opening_periods »
 * (start_date / end_date, enregistrées en Ymd par ACF et par l'import Tourinsoft).
 */

namespace App;

/**
 * Identifiants des prochains événements publiés, du plus proche au plus lointain.
 *
 * Un événement est à venir tant qu'une de ses périodes n'est pas terminée (fin, ou début si la fin est vide,
 * à partir d'aujourd'hui). Il est classé par sa prochaine date : aujourd'hui s'il est en cours, sinon le début
 * de sa prochaine période. Une seule requête SQL sur les métas, le répéteur ne se prêtant pas à une meta_query.
 */
function upcomingEventIds(int $limit): array
{
    global $wpdb;

    $today = current_time('Ymd');

    $ids = $wpdb->get_col($wpdb->prepare(
        "SELECT period_start.post_id
        FROM {$wpdb->postmeta} AS period_start
        INNER JOIN {$wpdb->posts} AS event
            ON event.ID = period_start.post_id
            AND event.post_type = 'event'
            AND event.post_status = 'publish'
        LEFT JOIN {$wpdb->postmeta} AS period_end
            ON period_end.post_id = period_start.post_id
            AND period_end.meta_key = REPLACE(period_start.meta_key, '_start_date', '_end_date')
        WHERE period_start.meta_key LIKE %s
            AND period_start.meta_value <> ''
            AND COALESCE(NULLIF(period_end.meta_value, ''), period_start.meta_value) >= %s
        GROUP BY period_start.post_id
        ORDER BY MIN(GREATEST(period_start.meta_value, %s)) ASC, period_start.post_id ASC
        LIMIT %d",
        $wpdb->esc_like('opening_periods_') . '%' . $wpdb->esc_like('_start_date'),
        $today,
        $today,
        $limit
    ));

    return array_map('intval', $ids);
}

/**
 * Prochaine période (start, end en Y-m-d) d'un événement : la première non terminée, ou null s'il est passé.
 * Une fin vide vaut le début (événement sur un jour).
 */
function eventNextPeriod(int $postId): ?array
{
    $today = current_time('Y-m-d');
    $periods = [];

    foreach (get_field('opening_periods', $postId) ?: [] as $period) {
        $start = $period['start_date'] ?? null;
        if (! $start) {
            continue;
        }

        $end = ($period['end_date'] ?? null) ?: $start;
        if ($end >= $today) {
            $periods[] = ['start' => $start, 'end' => $end];
        }
    }

    usort($periods, fn ($a, $b) => strcmp($a['start'], $b['start']));

    return $periods[0] ?? null;
}

/**
 * Date affichée sur la carte d'un événement (tag), ex. « Vendredi 15 octobre » :
 * - prochaine période sur un jour, ou pas encore commencée : son premier jour ;
 * - période de plusieurs jours déjà en cours : « Jusqu'au dimanche 20 octobre ».
 * L'année n'est ajoutée que si elle n'est pas l'année en cours. Null si l'événement est passé ou sans date.
 */
function eventDateLabel(int $postId): ?string
{
    $period = eventNextPeriod($postId);
    if (! $period) {
        return null;
    }

    $timezone = wp_timezone();
    $today = current_time('Y-m-d');
    $format = fn (string $date) => wp_date(
        substr($date, 0, 4) === substr($today, 0, 4) ? 'l j F' : 'l j F Y',
        (new \DateTimeImmutable($date, $timezone))->getTimestamp(),
        $timezone
    );

    if ($period['start'] < $today && $period['end'] > $today) {
        return sprintf(__('Jusqu’au %s', 'ot-chatillonnais'), $format($period['end']));
    }

    return ucfirst($format(max($period['start'], $today)));
}
