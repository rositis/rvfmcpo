<?php

/**
 * Implements hook_views_data().
 */

function rvfmcpo_custom_views_data(): array
{
  $data = array();
  /*
  $data['node']['table']['group'] = t('Content');
  $data['node']['update_status'] = array(
    'title' => t('Update Status'),
    'help' => t('The update status of the node.'),
    'field' => array(
      'handler' => 'rvfmcpo_custom_handler_field_update_status',
    ),
  );
  */

  // $data['node_field_data']['is_new'] = array(
  $data['node_field_data']['is_fnord'] = array(
    'title' => t('New Fnord'),
    'help' => t('Indicates if the node content is fnord or updated.'),
    'field' => array(
      'handler' => 'rvfmcpo_custom_views_handler_update_status',
      'click sortable' => TRUE,
    ),
  );


  return $data;
}



/**
 * Implements hook_views_data_alter().
 *
 * @param $data
 */
/*
function rvfmcpo_views_data_alter(&$data) {
  $data['node']['table']['group'] = t('Content');
  $data['rvfmcpo_custom_handler_field_update_status'] = array(
    'title' => t('Update Status'),
    'help' => t('The update status of the node.'),
    'field' => array(
      'handler' => 'rvfmcpo_handler_field_update_status',
    ),
  );
}
*/


