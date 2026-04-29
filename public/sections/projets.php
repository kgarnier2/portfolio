<?php
$db2 = getDB();
$galerieStmt = $db2->prepare('SELECT * FROM galerie_projets WHERE projet_id=? ORDER BY ordre,id');
?>
<section class="section" id="projets">
  <div class="section-header">
    <span class="section-num">03</span>
    <h2 class="section-title">Projets</h2>
    <div class="section-line"></div>
  </div>
  <?php if (empty($projets)): ?>
    <p>Aucun projet.</p>
  <?php else: ?>
  <div class="grid-3">
    <?php foreach ($projets as $p):
      $galerieStmt->execute([$p['id']]);
      $images = $galerieStmt->fetchAll();
    ?>
    <div class="project-card anim-fadeup">
      <div class="project-thumb">
        <div class="project-thumb-grid"></div>
        <?php if (!empty($images)): ?>
          <div class="project-slideshow" id="slide-<?= $p['id'] ?>">
            <?php foreach ($images as $i => $img): ?>
              <img src="<?= e($img['url']) ?>" alt="<?= e($img['legende'] ?? '') ?>"
                   class="project-slide <?= $i === 0 ? 'active' : '' ?>">
            <?php endforeach; ?>
            <?php if (count($images) > 1): ?>
              <button class="slide-btn prev" onclick="event.stopPropagation();doSlide('<?= $p['id'] ?>',-1)">‹</button>
              <button class="slide-btn next" onclick="event.stopPropagation();doSlide('<?= $p['id'] ?>',1)">›</button>
              <div class="slide-dots">
                <?php foreach ($images as $i => $img): ?>
                  <span class="slide-dot <?= $i === 0 ? 'active' : '' ?>"></span>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
        <?php else: ?>
          <div class="project-thumb-icon"><?= e($p['emoji'] ?? '💻') ?></div>
        <?php endif; ?>
      </div>

      <div class="project-body">
        <?php if (!empty($p['technologies'])): ?>
          <div class="tags-list">
            <?php foreach (explode(',', $p['technologies']) as $t): ?>
              <span class="tag"><?= e(trim($t)) ?></span>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <div class="project-title"><?= e($p['titre']) ?></div>

        <?php if (!empty($p['description'])): ?>
          <p class="project-desc"><?= e($p['description']) ?></p>
        <?php endif; ?>

        <?php if (!empty($p['lien_demo']) || !empty($p['lien_github'])): ?>
          <div class="project-links">
            <?php if (!empty($p['lien_demo'])): ?>
              <a href="<?= e($p['lien_demo']) ?>" target="_blank" rel="noopener" class="project-btn primary">
                Démo →
              </a>
            <?php endif; ?>
            <?php if (!empty($p['lien_github'])): ?>
              <a href="<?= e($p['lien_github']) ?>" target="_blank" rel="noopener" class="project-btn secondary">
                GitHub
              </a>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</section>

<style>
.project-slideshow{position:relative;width:100%;height:100%}
.project-slide{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:0;transition:opacity 0.4s}
.project-slide.active{opacity:1}
.slide-btn{position:absolute;top:50%;transform:translateY(-50%);background:rgba(0,0,0,0.6);border:none;color:white;width:30px;height:30px;cursor:pointer;font-size:1.1rem;display:flex;align-items:center;justify-content:center;z-index:10;transition:background 0.2s}
.slide-btn:hover{background:rgba(0,0,0,0.9)}
.slide-btn.prev{left:0.4rem}.slide-btn.next{right:0.4rem}
.slide-dots{position:absolute;bottom:0.5rem;left:50%;transform:translateX(-50%);display:flex;gap:4px;z-index:10}
.slide-dot{width:6px;height:6px;border-radius:50%;background:rgba(255,255,255,0.4);transition:background 0.2s}
.slide-dot.active{background:white}
/* Boutons projets — toujours visibles sous le texte */
.project-links{display:flex;gap:0.8rem;margin-top:1.2rem;flex-wrap:wrap}
.project-btn{padding:0.5rem 1.1rem;font-family:var(--mono);font-size:0.72rem;font-weight:700;letter-spacing:0.08em;text-decoration:none;display:inline-flex;align-items:center;transition:opacity 0.2s,transform 0.2s}
.project-btn:hover{opacity:0.8;transform:translateY(-1px)}
.project-btn.primary{background:var(--accent);color:var(--bg)}
.project-btn.secondary{background:transparent;color:var(--muted);border:1px solid var(--border)}
.project-btn.secondary:hover{color:var(--text);border-color:var(--accent)}
</style>
<script>
function doSlide(id, dir) {
  const container = document.getElementById('slide-' + id);
  if (!container) return;
  const slides = container.querySelectorAll('.project-slide');
  const dots   = container.querySelectorAll('.slide-dot');
  let current  = [...slides].findIndex(s => s.classList.contains('active'));
  slides[current].classList.remove('active');
  if (dots[current]) dots[current].classList.remove('active');
  current = (current + dir + slides.length) % slides.length;
  slides[current].classList.add('active');
  if (dots[current]) dots[current].classList.add('active');
}
</script>
