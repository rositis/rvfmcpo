<?php
/**
 * @file
 * Home page "Upcoming" block: next CPO meeting plus upcoming events.
 *
 * Variables:
 * - $meeting: title, url, join_url, place, from_schedule, date (month, day,
 *   weekday, long, time, iso); or NULL.
 * - $events: list of title, url, date.
 * - $meetings_url: URL of the Meetings page.
 */
?>
<div class="rvfm-home rvfm-upcoming">
  <?php if ($meeting): ?>
    <div class="rvfm-meeting">
      <div class="rvfm-datetile" aria-hidden="true">
        <span class="rvfm-datetile__month"><?php print $meeting['date']['month']; ?></span>
        <span class="rvfm-datetile__day"><?php print $meeting['date']['day']; ?></span>
        <span class="rvfm-datetile__weekday"><?php print $meeting['date']['weekday']; ?></span>
      </div>
      <div class="rvfm-meeting__body">
        <p class="rvfm-kicker"><?php print t('Next CPO meeting'); ?></p>
        <h3 class="rvfm-meeting__title"><a href="<?php print $meeting['url']; ?>"><?php print $meeting['title']; ?></a></h3>
        <p class="rvfm-meeting__when">
          <time datetime="<?php print $meeting['date']['iso']; ?>"><?php print $meeting['date']['long']; ?> &middot; <?php print $meeting['date']['time']; ?></time>
        </p>
        <p class="rvfm-meeting__place"><?php print $meeting['place']; ?></p>
        <?php if ($meeting['join_url']): ?>
          <p class="rvfm-actions">
            <a class="rvfm-button" href="<?php print $meeting['join_url']; ?>"><?php print t('Join on Zoom'); ?></a>
          </p>
        <?php endif; ?>
        <?php if ($meeting['from_schedule']): ?>
          <p class="rvfm-note"><?php print t('Regular first-Wednesday schedule. <a href="@url">Check Meetings</a> for agendas and changes.', array('@url' => $meetings_url)); ?></p>
        <?php endif; ?>
      </div>
    </div>
  <?php endif; ?>

  <?php if ($events): ?>
    <h3 class="rvfm-subhead"><?php print t('Community events'); ?></h3>
    <ul class="rvfm-events">
      <?php foreach ($events as $event): ?>
        <li class="rvfm-event">
          <span class="rvfm-datetile rvfm-datetile--small" aria-hidden="true">
            <span class="rvfm-datetile__month"><?php print $event['date']['month']; ?></span>
            <span class="rvfm-datetile__day"><?php print $event['date']['day']; ?></span>
          </span>
          <span class="rvfm-event__text">
            <a class="rvfm-event__link" href="<?php print $event['url']; ?>"><?php print $event['title']; ?></a>
            <time datetime="<?php print $event['date']['iso']; ?>"><?php print $event['date']['long']; ?><?php print $event['date']['time'] ? ' &middot; ' . $event['date']['time'] : ''; ?></time>
          </span>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>

  <p class="rvfm-more"><a href="<?php print $meetings_url; ?>"><?php print t('Agendas and minutes'); ?> <span aria-hidden="true">&rarr;</span></a></p>
</div>
