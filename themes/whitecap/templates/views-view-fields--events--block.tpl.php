<?php // This template is used for the Events block on the home page. ?>
<div class="calendar-box">
  <div class="calendar-box-month">
    <?php print render($row->field_field_date_1); ?>
  </div>
  <div class="calendar-box-day-number">
    <?php print render($row->field_field_date_2); ?>
  </div>
  <div class="calendar-box-day-of-week">
    <?php print render($row->field_field_date_3); ?>
  </div>
</div>
<div class="event-description">
  <div class="views-field-node-title">
    <a href="<?php print backdrop_lookup_path('alias', 'node/' . $row->nid); ?>">
      <?php print render($row->node_title); ?>
    </a>
  </div>
  <div class="views-field-field-body">
    <?php print render($row->field_body); ?>
  </div>
  <?php ?>
</div>
