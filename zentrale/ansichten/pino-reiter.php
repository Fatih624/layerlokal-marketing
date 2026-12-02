<?php /** Reiter im Bereich „Pino und Serie“. $reiter = 'material', 'stil' oder 'archiv'. */ $archivZahl = archiv_anzahl(); ?>
<nav class="reiter" aria-label="Pino und Serie">
  <a href="/pino"<?= $reiter === 'material' ? ' aria-current="page"' : '' ?>>Figuren &amp; Produktion</a>
  <a href="/stil"<?= $reiter === 'stil' ? ' aria-current="page"' : '' ?>>Stil (FLOW)</a>
  <a href="/archiv"<?= $reiter === 'archiv' ? ' aria-current="page"' : '' ?>>Archiv<?php if ($archivZahl > 0): ?> <span class="chip__zahl"><?= $archivZahl ?></span><?php endif; ?></a>
</nav>
