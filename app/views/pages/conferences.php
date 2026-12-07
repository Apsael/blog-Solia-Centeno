<?php
/** @var array $conferences */
$now = date('Y-m-d');
$upcoming = [];
$past = [];
foreach ($conferences as $c) {
    if (($c['event_date'] ?? '') >= $now) $upcoming[] = $c; else $past[] = $c;
}
usort($upcoming, fn($a,$b) => strcmp($a['event_date'], $b['event_date']));
?>
<section class="page-hero">
    <div class="container page-hero-inner">
        <span class="eyebrow">Encuentros y actividades</span>
        <h1 class="page-hero-title">Conferencias</h1>
        <p class="page-hero-lead">Charlas, talleres y entrevistas dedicadas al desarrollo del ser, la educación consciente y el crecimiento personal.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if (!empty($upcoming)): ?>
            <div class="section-heading reveal">
                <span class="eyebrow eyebrow-dark">Próximos eventos</span>
                <h2 class="section-title">Agenda abierta</h2>
            </div>
            <div class="conference-list">
                <?php foreach ($upcoming as $event): ?>
                    <?php
                        $date = $event['event_date'];
                        $ts = strtotime($date);
                        $months = [1=>'ENE','FEB','MAR','ABR','MAY','JUN','JUL','AGO','SEP','OCT','NOV','DIC'];
                        $day = date('d', $ts);
                        $mon = $months[(int)date('n', $ts)];
                        $year = date('Y', $ts);
                        $location = trim((string)($event['location'] ?? ''));
                        $desc = trim((string)($event['description'] ?? ''));
                        $title = (string)$event['title'];
                        $details = $desc . ($location ? "\nLugar: {$location}" : '') . "\nMás información: https://soliacenteno.com/conferencias";
                        $gcal = 'https://calendar.google.com/calendar/render?action=TEMPLATE'
                            . '&text=' . rawurlencode($title)
                            . '&dates=' . gmdate('Ymd', strtotime($date)) . '/' . gmdate('Ymd', strtotime(($event['event_end_date'] ?: $date) . ' +1 day'))
                            . '&details=' . rawurlencode($details)
                            . '&location=' . rawurlencode($location)
                            . '&sf=true&output=xml';
                        $icsUrl = asset('calendar.php?id=' . (int)$event['id']);
                    ?>
                    <article class="conference-card reveal">
                        <div class="conference-date">
                            <span class="conference-day"><?= e($day) ?></span>
                            <span class="conference-mon"><?= e($mon) ?></span>
                            <span class="conference-year"><?= e($year) ?></span>
                        </div>
                        <div class="conference-body">
                            <div class="conference-top">
                                <span class="badge badge-upcoming">Próximo</span>
                            </div>
                            <h3 class="conference-title"><?= e($title) ?></h3>
                            <?php if ($desc !== ''): ?><p class="conference-desc"><?= e($desc) ?></p><?php endif; ?>
                            <?php if ($location !== ''): ?>
                                <p class="conference-location"><i class="fa-solid fa-location-dot"></i> <?= e($location) ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="conference-actions">
                            <a class="btn btn-sm btn-primary js-add-calendar" href="<?= e($icsUrl) ?>" data-gcal="<?= e($gcal) ?>" data-ics="<?= e($icsUrl) ?>">
                                <i class="fa-regular fa-calendar-plus"></i> Agregar al calendario
                            </a>
                            <?php if (!empty($event['event_url'])): ?>
                                <a class="btn btn-sm btn-outline" href="<?= e($event['event_url']) ?>" target="_blank" rel="noopener">Ver más</a>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="section-heading reveal" style="margin-top: <?= !empty($upcoming) ? '56px' : '0' ?>;">
            <span class="eyebrow eyebrow-dark">Trayectoria</span>
            <h2 class="section-title">Conferencias y participaciones</h2>
        </div>
        <div class="conference-list">
            <?php foreach ($past as $event): ?>
                <?php
                    $ts = strtotime($event['event_date']);
                    $months = [1=>'ENE','FEB','MAR','ABR','MAY','JUN','JUL','AGO','SEP','OCT','NOV','DIC'];
                    $day = date('d', $ts);
                    $mon = $months[(int)date('n', $ts)];
                    $year = date('Y', $ts);
                    $location = trim((string)($event['location'] ?? ''));
                    $desc = trim((string)($event['description'] ?? ''));
                ?>
                <article class="conference-card reveal">
                    <div class="conference-date conference-date-muted">
                        <span class="conference-day"><?= e($day) ?></span>
                        <span class="conference-mon"><?= e($mon) ?></span>
                        <span class="conference-year"><?= e($year) ?></span>
                    </div>
                    <div class="conference-body">
                        <div class="conference-top">
                            <span class="badge badge-past">Realizado</span>
                        </div>
                        <h3 class="conference-title"><?= e($event['title']) ?></h3>
                        <?php if ($desc !== ''): ?><p class="conference-desc"><?= e($desc) ?></p><?php endif; ?>
                        <?php if ($location !== ''): ?>
                            <p class="conference-location"><i class="fa-solid fa-location-dot"></i> <?= e($location) ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="conference-actions">
                        <span class="btn btn-sm btn-disabled" aria-disabled="true" title="Este evento ya finalizó">
                            <i class="fa-regular fa-calendar-check"></i> Evento finalizado
                        </span>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <?php if (empty($conferences)): ?>
            <div class="empty-state"><p>Pronto se publicarán nuevas conferencias.</p></div>
        <?php endif; ?>
    </div>
</section>
