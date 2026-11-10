<?php
/**
 * @file
 * Whitecap preprocess functions and theme function overrides.
 */
function whitecap_preprocess_views_view_fields(&$vars) {
  $view = $vars['view'];
  if($view->name == 'events') {

    // $vars['title'] = $vars['fields']['title']->content;
    // $vars['date_1'] = $vars['fields']['field_date_1']->content;
    // $vars['date_2'] = $vars['fields']['field_date_2']->content;
    // $vars['date_3'] = $vars['fields']['field_date_3']->content;
    // $vars['node_title'] = $vars['fields']['node_title']->content;
    // $vars['field_body'] = $vars['fields']['field_body']->content;
  }
}

/**
 * Implements template_preprocess_layout().
 *
 * Adds the header painting by Neal Philpott as its own element below the
 * site header, instead of a background image behind the title and menu.
 * The front page shows a large view of the painting; other pages show a slim
 * strip. Layout templates print it with $painting.
 */
function whitecap_preprocess_layout(&$variables) {
  // Only the site's own front-end layouts include the painting.
  // Skip admin previews and any layout without a template we recognize.
  if (!empty($variables['admin']) || empty($variables['layout']) || !in_array($variables['layout']->layout_template, array('redland', 'viola'))) {
    return;
  }

  $is_front = backdrop_is_front_page();
  $base = base_path() . backdrop_get_path('theme', 'whitecap') . '/images/painting/neal-philpott-';
  $widths = array(800, 1200, 1600, 2400);
  $srcset = array('jpg' => array(), 'webp' => array());
  foreach ($widths as $width) {
    foreach (array_keys($srcset) as $ext) {
      $srcset[$ext][] = $base . $width . '.' . $ext . ' ' . $width . 'w';
    }
  }

  $alt = t('Painting by Neal Philpott of a golden field in late light, edged by dark evergreens and silvery trees, with blue hills in the distance.');
  $credit = l(t('Painting by Neal Philpott'), 'https://nealphilpott.com/', array(
    'attributes' => array('class' => array('rvfm-painting__credit-link')),
  ));

  $img = '<img src="' . $base . '1600.jpg"'
    . ' srcset="' . implode(', ', $srcset['jpg']) . '"'
    . ' sizes="100vw" width="3200" height="1451"'
    . ' alt="' . check_plain($alt) . '"'
    . ($is_front ? ' fetchpriority="high"' : ' loading="lazy"')
    . ' decoding="async">';

  $variables['painting'] = '<figure class="rvfm-painting' . ($is_front ? ' rvfm-painting--feature' : ' rvfm-painting--strip') . '">'
    . '<picture>'
    . '<source type="image/webp" srcset="' . implode(', ', $srcset['webp']) . '" sizes="100vw">'
    . $img
    . '</picture>'
    . '<figcaption class="rvfm-painting__credit">' . $credit . '</figcaption>'
    . '</figure>';
}
