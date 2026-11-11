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

  // Land use application pages print their own heading (with the status
  // badge) in node--land-use-application.tpl.php.
  $node = menu_get_object();
  if ($node && $node->type == 'land_use_application' && arg(2) === NULL) {
    $variables['title'] = '';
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

/**
 * Implements template_preprocess_node().
 */
function whitecap_preprocess_node(&$variables) {
  if ($variables['type'] == 'land_use_application' && $variables['view_mode'] == 'full') {
    _whitecap_preprocess_land_use_application($variables);
  }
}

/**
 * Builds the variables for node--land-use-application.tpl.php.
 *
 * Everything the template prints is prepared here, so the template itself
 * only arranges markup.
 */
function _whitecap_preprocess_land_use_application(&$variables) {
  $node = $variables['node'];

  // Status badge. The CSS modifier is derived from the list value, so a new
  // value added to the field still gets a (neutral) badge.
  $status_items = field_get_items('node', $node, 'field_application_status');
  $status = $status_items ? $status_items[0]['value'] : '';
  $variables['lua_status'] = $status ? check_plain($status) : '';
  $variables['lua_status_class'] = $status ? 'lua-status--' . backdrop_clean_css_identifier(strtolower($status)) : '';

  // Initial filing date, as a readable date plus a machine-readable one.
  $variables['lua_filed'] = '';
  $variables['lua_filed_iso'] = '';
  $date_items = field_get_items('node', $node, 'field_initial_filing');
  if ($date_items && !empty($date_items[0]['value'])) {
    $timestamp = strtotime($date_items[0]['value']);
    if ($timestamp) {
      $variables['lua_filed'] = format_date($timestamp, 'custom', 'F j, Y');
      $variables['lua_filed_iso'] = date('Y-m-d', $timestamp);
    }
  }

  // Site address: one line for display and for the map query.
  $variables['lua_address'] = '';
  $variables['lua_map'] = array();
  $address_items = field_get_items('node', $node, 'field_site_address');
  if ($address_items) {
    $a = $address_items[0];
    $street = trim(implode(' ', array_filter(array($a['thoroughfare'] ?? '', $a['premise'] ?? ''))));
    $region = trim(implode(' ', array_filter(array($a['administrative_area'] ?? '', $a['postal_code'] ?? ''))));
    $parts = array_filter(array($street, $a['locality'] ?? '', $region));
    if ($parts) {
      $one_line = implode(', ', $parts);
      $variables['lua_address'] = check_plain($one_line);
      $query = rawurlencode($one_line);

      // The Maps Embed API is free but needs a key. Put it in settings.php
      // (kept out of Git):
      //   $settings['rvfm_google_maps_embed_key'] = 'YOUR-KEY';
      // Without a key, fall back to Google's keyless embed URL.
      $key = settings_get('rvfm_google_maps_embed_key');
      $variables['lua_map'] = array(
        'embed' => $key
          ? 'https://www.google.com/maps/embed/v1/place?key=' . rawurlencode($key) . '&q=' . $query
          : 'https://maps.google.com/maps?q=' . $query . '&z=15&output=embed',
        'open' => 'https://www.google.com/maps/search/?api=1&query=' . $query,
        'directions' => 'https://www.google.com/maps/dir/?api=1&destination=' . $query,
      );
    }
  }

  // Summary (body), rendered through its text format.
  $variables['lua_summary'] = '';
  $body_items = field_get_items('node', $node, 'body');
  if ($body_items && trim($body_items[0]['value']) !== '') {
    $variables['lua_summary'] = check_markup($body_items[0]['value'], $body_items[0]['format']);
  }

  // Documents, in the order a reader needs them.
  $groups = array(
    'field_decision' => t('County decision'),
    'field_complete_application' => t('Complete application'),
    'field_additional_documentation' => t('Additional information'),
  );
  $documents = array();
  foreach ($groups as $field_name => $group_label) {
    $items = field_get_items('node', $node, $field_name);
    if (!$items) {
      continue;
    }
    foreach ($items as $file) {
      if (isset($file['display']) && !$file['display']) {
        continue;
      }
      $extension = strtoupper(pathinfo($file['filename'], PATHINFO_EXTENSION));
      $name = !empty($file['description']) ? $file['description'] : _whitecap_readable_filename($file['filename']);
      $documents[] = array(
        'group' => $group_label,
        'name' => check_plain($name),
        'url' => file_create_url($file['uri']),
        'meta' => trim($extension . (!empty($file['filesize']) ? ' · ' . format_size($file['filesize']) : '')),
        'is_decision' => $field_name == 'field_decision',
      );
    }
  }
  $variables['lua_documents'] = $documents;

  // Progress steps: Filed -> Under review -> Decision.
  $has_decision_file = (bool) field_get_items('node', $node, 'field_decision');
  $decided = ($status && $status != 'Pending') || $has_decision_file;
  $variables['lua_steps'] = array(
    array(
      'label' => t('Filed with the County'),
      'detail' => $variables['lua_filed'],
      'state' => $variables['lua_filed'] ? 'done' : 'todo',
    ),
    array(
      'label' => t('Under review'),
      'detail' => $decided ? '' : t('In progress'),
      'state' => $decided ? 'done' : 'current',
    ),
    array(
      'label' => t('Decision'),
      'detail' => $decided ? (($status && $status != 'Pending') ? check_plain($status) : t('Posted')) : t('Not yet issued'),
      'state' => $decided ? 'done' : 'todo',
    ),
  );

  // A nudge for editors only: a decision is attached but the status was
  // never updated (the most common data problem found in the audit).
  $variables['lua_editor_notice'] = '';
  if ($has_decision_file && $status == 'Pending' && node_access('update', $node)) {
    $variables['lua_editor_notice'] = t('A decision document is attached, but the status is still "Pending". <a href="@edit">Update the status</a>.', array('@edit' => url('node/' . $node->nid . '/edit')));
  }

  $variables['lua_list_url'] = url('land-use-applications');
}

/**
 * Turns "z0515-24_decision_final_2.pdf" into "Z0515-24 decision final 2".
 */
function _whitecap_readable_filename($filename) {
  $name = pathinfo($filename, PATHINFO_FILENAME);
  $name = preg_replace('/[_]+/', ' ', $name);
  $name = preg_replace('/\s+/', ' ', $name);
  return backdrop_ucfirst(trim($name));
}
