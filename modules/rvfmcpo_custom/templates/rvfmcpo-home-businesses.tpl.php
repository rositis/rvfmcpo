<?php
/**
 * @file
 * Home page "Local businesses" block: directory categories as quick links.
 *
 * Variables:
 * - $categories: list of label, full, count, url (busiest first, up to 8).
 * - $total: number of published listings.
 * - $directory_url, $contact_url.
 */
?>
<div class="rvfm-home rvfm-businesses">
  <?php if ($total): ?>
    <p class="rvfm-businesses__intro">
      <?php print format_plural($total, 'Find <strong>1</strong> local business or service in the CPO area.', 'Find <strong>@count</strong> local businesses and services in the CPO area.'); ?>
    </p>
  <?php endif; ?>

  <?php if ($categories): ?>
    <ul class="rvfm-chips" aria-label="<?php print t('Popular categories'); ?>">
      <?php foreach ($categories as $category): ?>
        <li>
          <a class="rvfm-chip" href="<?php print $category['url']; ?>" title="<?php print $category['full']; ?>">
            <?php print $category['label']; ?>
            <span class="rvfm-chip__count"><span class="element-invisible"><?php print t('listings:'); ?> </span><?php print $category['count']; ?></span>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>

  <p class="rvfm-actions">
    <a class="rvfm-button" href="<?php print $directory_url; ?>"><?php print t('Browse the directory'); ?></a>
  </p>
  <p class="rvfm-note"><?php print t('Run a local business? <a href="@url">Ask to be listed</a>.', array('@url' => $contact_url)); ?></p>
</div>
