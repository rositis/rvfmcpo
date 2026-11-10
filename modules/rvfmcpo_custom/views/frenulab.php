<?php
/*
 * @file
 *
 * A Views filter handler for showing if a node is new or updated.
 */
class rvfmCPOCustomHandlerFieldNewOrUpdated extends views_handler_field_node {
  // The fields we need are the revision data.
  //
  // If the node is updated, return the string "Updated"
  // Nodes are new (not updated)if the node.created and node.changed values are the same.
  // Otherwise, return the string "New".
}




/*
  function get_value_options() {

    $products = [];

    // database query
    $result = db_query("SELECT related.field_dam_related_product_nid, n.title
FROM {field_data_field_dam_related_product} AS related
LEFT OUTER JOIN {field_data_field_business_entity} AS be ON be.entity_id = related.field_dam_related_product_nid
LEFT OUTER JOIN {field_data_taxonomy_vocabulary_1} AS tv ON tv.entity_id = related.field_dam_related_product_nid
LEFT OUTER JOIN {taxonomy_term_data} AS betid ON betid.tid = be.field_business_entity_tid
LEFT OUTER JOIN {taxonomy_term_data} AS bettv ON bettv.tid = tv.taxonomy_vocabulary_1_tid
INNER JOIN {node} as n ON n.nid = related.field_dam_related_product_nid
WHERE bettv.name = 'Active' AND betid.name = 'Fluke DCI' AND n.status = 1");

    /* SQL Query for testing
    SELECT DISTINCT related.field_dam_related_product_nid, n.title, n.status, betid.name, bettv.name
FROM field_data_field_dam_related_product AS related
LEFT OUTER JOIN field_data_field_business_entity AS be ON be.entity_id = related.entity_id
LEFT OUTER JOIN field_data_taxonomy_vocabulary_1 AS tv ON tv.entity_id = related.field_dam_related_product_nid
LEFT OUTER JOIN taxonomy_term_data AS betid ON betid.tid = be.field_business_entity_tid
LEFT OUTER JOIN taxonomy_term_data AS bettv ON bettv.tid = tv.taxonomy_vocabulary_1_tid
INNER JOIN node as n ON n.nid = related.field_dam_related_product_nid
WHERE bettv.name = 'Active' AND betid.name = 'Fluke DCI'
    */
/*
    if (!empty($result)) {

      foreach ($result as $node) {
        $products[$node->field_dam_related_product_nid] = $node->title;
      }
      natsort($products);
      $this->value_options = $products;
    }
    return $products;
  }
*/

