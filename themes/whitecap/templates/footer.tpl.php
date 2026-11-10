<?php

?>
<div class="fnord">
  Fnord.
</div>
<div id="footer-wrapper">
    <!-- !Footer -->
    <footer>
        <div id="footer-inner">
            <div id="powered-by">
                <a href="/"><img src="/sites/all/themes/behavioralos_balto/images/bos-icon@2x.png" alt="BehavioralOS" /></a>
                <p id="copyright">Copyright &copy; <?php print date('Y'); ?>  Temenos, Inc.<br />DBA BehavioralOS&reg;</p>
            </div>
          <?php if ($content): ?>
            <?php print $outer_prefix . $inner_prefix . $content . $inner_suffix . $outer_suffix; ?>
          <?php endif; ?>
        </div>
    </footer>
</div>

