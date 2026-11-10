<?php
// dpm($row);
?>
<div class="alert-icon">
  <?php print render($row->field_field_alert_icon); ?>
</div>
<div class="alert-details">
  <h2 class="alert-title">
    <?php if ($row->taxonomy_term_data_node_name): ?>
      <a href="<?php print backdrop_lookup_path('alias', 'node/' . $row->nid); ?>">
      <?php print render($row->taxonomy_term_data_node_name) . " "; ?>
      <?php print t("Alert: ") . render($row->node_title); ?></a>
    <?php else: ?>
      <?php print t("Emergency Alert"); // Fallback ?>
    <?php endif; ?>
    </h2>
  <?php print render($row->field_body); ?>
</div>
