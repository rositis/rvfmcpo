<?php
/**
 * @file
 * Home page "Land use notices" block.
 *
 * Variables:
 * - $items: list of title, url, status, status_class, summary, filed,
 *   filed_iso.
 * - $list_url: URL of the Land Use Applications page.
 */
?>
<div class="rvfm-home rvfm-land-use">
  <?php if ($items): ?>
    <ul class="rvfm-notices">
      <?php foreach ($items as $item): ?>
        <li class="rvfm-notice">
          <div class="rvfm-notice__head">
            <a class="rvfm-notice__link" href="<?php print $item['url']; ?>"><?php print $item['title']; ?></a>
            <?php if ($item['status']): ?>
              <span class="lua-status <?php print $item['status_class']; ?>"><?php print $item['status']; ?></span>
            <?php endif; ?>
          </div>
          <?php if ($item['summary']): ?>
            <p class="rvfm-notice__summary"><?php print $item['summary']; ?></p>
          <?php endif; ?>
          <?php if ($item['filed']): ?>
            <p class="rvfm-notice__meta"><?php print t('Filed'); ?> <time datetime="<?php print $item['filed_iso']; ?>"><?php print $item['filed']; ?></time></p>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php else: ?>
    <p class="rvfm-empty"><?php print t('No land use applications have been posted.'); ?></p>
  <?php endif; ?>
  <p class="rvfm-more"><a href="<?php print $list_url; ?>"><?php print t('All land use applications'); ?> <span aria-hidden="true">&rarr;</span></a></p>
</div>
