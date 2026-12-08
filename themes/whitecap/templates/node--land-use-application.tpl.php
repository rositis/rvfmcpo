<?php
/**
 * @file
 * Full-page display of a Land Use Application.
 *
 * Variables are prepared in _whitecap_preprocess_land_use_application():
 * - $lua_status, $lua_status_class: status text and badge modifier class.
 * - $lua_filed, $lua_filed_iso: initial filing date.
 * - $lua_address: one-line site address; $lua_map: embed/open/directions URLs.
 * - $lua_summary: rendered body.
 * - $lua_documents: list of files (group, name, url, meta, is_decision).
 * - $lua_steps: progress steps (label, detail, state: done|current|todo).
 * - $lua_editor_notice: data warning, shown to editors only.
 * - $lua_list_url: URL of the Land Use Applications list.
 *
 * Teasers and other view modes fall back to the standard node template.
 */
?>
<?php if ($view_mode != 'full'): ?>
  <?php include backdrop_get_path('module', 'node') . '/templates/node.tpl.php'; ?>
<?php else: ?>
<article class="lua <?php print implode(' ', $classes); ?>"<?php print backdrop_attributes($attributes); ?>>

  <header class="lua-header">
    <a class="lua-back" href="<?php print $lua_list_url; ?>">
      <span aria-hidden="true">&larr;</span> <?php print t('All land use applications'); ?>
    </a>
    <p class="lua-eyebrow"><?php print t('Land Use Application'); ?></p>
    <div class="lua-title-row">
      <?php print render($title_prefix); ?>
      <h1 class="lua-title"><?php print $title; ?></h1>
      <?php print render($title_suffix); ?>
      <?php if ($lua_status): ?>
        <span class="lua-status <?php print $lua_status_class; ?>"><?php print $lua_status; ?></span>
      <?php endif; ?>
    </div>

    <dl class="lua-facts">
      <?php if ($lua_filed): ?>
        <div class="lua-fact">
          <dt><?php print t('Filed'); ?></dt>
          <dd><time datetime="<?php print $lua_filed_iso; ?>"><?php print $lua_filed; ?></time></dd>
        </div>
      <?php endif; ?>
      <?php if ($lua_address): ?>
        <div class="lua-fact">
          <dt><?php print t('Site'); ?></dt>
          <dd><?php print $lua_address; ?></dd>
        </div>
      <?php endif; ?>
      <div class="lua-fact">
        <dt><?php print t('Documents'); ?></dt>
        <dd><?php print format_plural(count($lua_documents), '1 file', '@count files'); ?></dd>
      </div>
    </dl>
  </header>

  <?php if ($lua_editor_notice): ?>
    <div class="lua-editor-notice" role="note"><?php print $lua_editor_notice; ?></div>
  <?php endif; ?>

  <ol class="lua-steps" aria-label="<?php print t('Application progress'); ?>">
    <?php foreach ($lua_steps as $step): ?>
      <li class="lua-step lua-step--<?php print $step['state']; ?>"<?php print $step['state'] == 'current' ? ' aria-current="step"' : ''; ?>>
        <span class="lua-step__marker" aria-hidden="true"></span>
        <span class="lua-step__label"><?php print $step['label']; ?></span>
        <?php if ($step['detail']): ?>
          <span class="lua-step__detail"><?php print $step['detail']; ?></span>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ol>

  <div class="lua-body">
    <div class="lua-main">
      <section class="lua-card" aria-labelledby="lua-summary-heading">
        <h2 id="lua-summary-heading" class="lua-card__title"><?php print t('Summary'); ?></h2>
        <?php if ($lua_summary): ?>
          <div class="lua-summary"><?php print $lua_summary; ?></div>
        <?php else: ?>
          <p class="lua-empty"><?php print t('No summary has been added yet. The complete application below has the full details.'); ?></p>
        <?php endif; ?>
      </section>

      <section class="lua-card" aria-labelledby="lua-docs-heading">
        <h2 id="lua-docs-heading" class="lua-card__title"><?php print t('Documents'); ?></h2>
        <?php if ($lua_documents): ?>
          <ul class="lua-docs">
            <?php foreach ($lua_documents as $doc): ?>
              <li class="lua-doc<?php print $doc['is_decision'] ? ' lua-doc--decision' : ''; ?>">
                <svg class="lua-doc__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6 2h8l6 6v12a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2zm7 1.5V9h5.5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M8 13h8M8 16.5h8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                <span class="lua-doc__text">
                  <span class="lua-doc__group"><?php print $doc['group']; ?></span>
                  <a class="lua-doc__link" href="<?php print $doc['url']; ?>"><?php print $doc['name']; ?></a>
                  <span class="lua-doc__meta"><?php print $doc['meta']; ?></span>
                </span>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <p class="lua-empty"><?php print t('No documents have been posted yet.'); ?></p>
        <?php endif; ?>
      </section>
    </div>

    <aside class="lua-aside">
      <?php if ($lua_map): ?>
        <section class="lua-card lua-card--map" aria-labelledby="lua-map-heading">
          <h2 id="lua-map-heading" class="lua-card__title"><?php print t('Location'); ?></h2>
          <div class="lua-map">
            <iframe src="<?php print check_plain($lua_map['embed']); ?>" title="<?php print t('Map of @address', array('@address' => $lua_address)); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
          </div>
          <p class="lua-map__address"><?php print $lua_address; ?></p>
          <p class="lua-map__links">
            <a href="<?php print check_plain($lua_map['open']); ?>"><?php print t('Open in Google Maps'); ?></a>
            <a href="<?php print check_plain($lua_map['directions']); ?>"><?php print t('Directions'); ?></a>
          </p>
        </section>
      <?php endif; ?>

      <section class="lua-card lua-card--involve" aria-labelledby="lua-involve-heading">
        <h2 id="lua-involve-heading" class="lua-card__title"><?php print t('Have something to say?'); ?></h2>
        <p><?php print t('The CPO reviews land use applications at its monthly meetings and sends recommendations to the County. Residents are welcome to attend and comment.'); ?></p>
        <p class="lua-involve__links">
          <a href="<?php print url('meetings'); ?>"><?php print t('Meetings'); ?></a>
          <a href="<?php print url('contact'); ?>"><?php print t('Contact the CPO'); ?></a>
        </p>
      </section>
    </aside>
  </div>

  <?php print render($content['links']); ?>
</article>
<?php endif; ?>
