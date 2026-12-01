<?php /** Reiter im Bereich „Pino und Serie“. $reiter = 'material' oder 'stil'. */ ?>
<nav class="reiter" aria-label="Pino und Serie">
  <a href="/pino"<?= $reiter === 'material' ? ' aria-current="page"' : '' ?>>Figuren &amp; Produktion</a>
  <a href="/stil"<?= $reiter === 'stil' ? ' aria-current="page"' : '' ?>>Stil (FLOW)</a>
</nav>
