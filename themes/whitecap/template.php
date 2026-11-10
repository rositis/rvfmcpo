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
