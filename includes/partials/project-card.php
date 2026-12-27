<?php
/**
 * Renders a single project card.
 * Usage: render_project_card($project_array, $root_dir, $is_filterable = false);
 */
if (!function_exists('render_project_card')) {
    function render_project_card(array $p, $root_dir, $is_filterable = false) {
        $href        = trim((string) ($p['url'] ?? ''));
        $github      = trim((string) ($p['github'] ?? ''));
        $img         = trim((string) ($p['image'] ?? ''));
        $has_img     = $img !== '' && is_file(rtrim($root_dir, '/\\') . '/' . ltrim($img, '/'));
        $techs       = array_values(array_filter(array_map('trim', (array) ($p['tech'] ?? []))));
        $techs_lower = array_map('strtolower', $techs);
        $is_live     = !empty($p['live']) && $href !== '';
        $search_blob = strtolower(($p['title'] ?? '') . ' ' . ($p['description'] ?? '') . ' ' . implode(' ', $techs));
        $badge       = $is_live
            ? (!empty($p['featured']) ? 'Featured · Live' : 'Live')
            : (!empty($p['featured']) ? 'Featured' : '');
        $words       = preg_split('/\s+/', trim((string) ($p['title'] ?? 'P')));
        $initials    = strtoupper(substr($words[0] ?? 'P', 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));

        $modal_payload = json_encode([
            'title'       => $p['title'] ?? '',
            'description' => $p['description'] ?? '',
            'features'    => array_values((array) ($p['features'] ?? [])),
            'tech'        => $techs,
            'url'         => $is_live ? $href : '',
            'github'      => $github,
            'live'        => $is_live,
            'image'       => $has_img ? app_url($img) : '',
            'initials'    => $initials,
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        ?>
        <article class="pcard glass gradient-border<?= $is_filterable ? '' : ' reveal' ?>"
                 <?php if ($is_filterable): ?>
                   data-tech="<?= e('|' . implode('|', $techs_lower) . '|') ?>"
                   data-live="<?= $is_live ? '1' : '0' ?>"
                   data-search="<?= e($search_blob) ?>"
                 <?php endif; ?>>
          <?php if ($href !== ''): ?>
            <a class="thumb" href="<?= e($href) ?>" target="_blank" rel="noopener" tabindex="-1">
          <?php else: ?>
            <div class="thumb">
          <?php endif; ?>
            <?php if ($has_img): ?>
              <img src="<?= e(app_url($img)) ?>" alt="<?= e($p['title'] ?? '') ?>" loading="lazy">
            <?php else: ?>
              <div class="thumb-placeholder" aria-hidden="true">
                <span class="thumb-monogram text-gradient"><?= e($initials) ?></span>
                <span class="mono tiny muted"><?= e($techs[0] ?? 'Web Project') ?></span>
              </div>
            <?php endif; ?>
            <?php if ($badge !== ''): ?><span class="tag"><?= e($badge) ?></span><?php endif; ?>
          <?= $href !== '' ? '</a>' : '</div>' ?>

          <div class="pbody">
            <h3>
              <?php if ($href !== ''): ?>
                <a href="<?= e($href) ?>" target="_blank" rel="noopener"><?= e($p['title'] ?? '') ?></a>
              <?php else: ?>
                <?= e($p['title'] ?? '') ?>
              <?php endif; ?>
            </h3>
            <p class="pdesc"><?= e($p['description'] ?? '') ?></p>
            <?php if (!empty($techs)): ?>
              <div class="langs">
                <?php foreach (array_slice($techs, 0, 4) as $t): ?>
                  <span class="lang"><?= e($t) ?></span>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
            <div class="actions">
              <?php if ($is_live): ?>
                <a class="btn btn-hero btn-sm" href="<?= e($href) ?>" target="_blank" rel="noopener">
                  Live Demo <?= icon('external', 'icon xs') ?>
                </a>
              <?php endif; ?>
              <?php if ($github !== ''): ?>
                <a class="btn btn-ghost btn-sm" href="<?= e($github) ?>" target="_blank" rel="noopener">
                  <?= icon('github', 'icon xs') ?> Code
                </a>
              <?php endif; ?>
              <button type="button" class="btn btn-glass btn-sm" data-project-open="<?= e($modal_payload) ?>">
                Details
              </button>
            </div>
          </div>
        </article>
        <?php
    }
}
