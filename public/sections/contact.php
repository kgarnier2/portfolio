<?php
/**
 * public/sections/contact.php
 * Formulaire via Formspree (fonctionne sur tous les hébergeurs)
 * Remplacez VOTRE_ENDPOINT par votre URL Formspree
 */

// ⬇️ Collez ici votre endpoint Formspree
// Ex: https://formspree.io/f/xyzabcde
$formspree_url = 'https://formspree.io/f/mbdpqnwl';
?>
<div class="section-alt" id="contact">
<section class="section">
  <div class="section-header">
    <span class="section-num">✉</span>
    <h2 class="section-title">Contact</h2>
    <div class="section-line"></div>
  </div>

  <div style="display:grid;grid-template-columns:1fr 1fr;gap:4rem;align-items:start">

    <!-- Liens de contact -->
    <div class="anim-fadeup">
      <p style="margin-bottom:2rem">
        Vous avez un projet, une proposition de stage ou une alternance ?
        N'hésitez pas à me contacter.
      </p>
      <div style="display:flex;flex-direction:column;gap:0.8rem">
        <?php if(!empty($profil['email'])): ?>
          <a href="mailto:<?= e($profil['email']) ?>" class="contact-link">
            <span class="contact-link-icon">✉️</span>
            <div><div class="contact-link-label">Email</div><div class="contact-link-val"><?= e($profil['email']) ?></div></div>
            <span class="contact-link-arrow">→</span>
          </a>
        <?php endif; ?>
        <?php if(!empty($profil['telephone'])): ?>
          <a href="tel:<?= e($profil['telephone']) ?>" class="contact-link">
            <span class="contact-link-icon">📞</span>
            <div><div class="contact-link-label">Téléphone</div><div class="contact-link-val"><?= e($profil['telephone']) ?></div></div>
            <span class="contact-link-arrow">→</span>
          </a>
        <?php endif; ?>
        <?php if(!empty($profil['linkedin'])): ?>
          <a href="<?= e($profil['linkedin']) ?>" target="_blank" class="contact-link">
            <span class="contact-link-icon">💼</span>
            <div><div class="contact-link-label">LinkedIn</div></div>
            <span class="contact-link-arrow">→</span>
          </a>
        <?php endif; ?>
        <?php if(!empty($profil['github'])): ?>
          <a href="<?= e($profil['github']) ?>" target="_blank" class="contact-link">
            <span class="contact-link-icon">🐙</span>
            <div><div class="contact-link-label">GitHub</div></div>
            <span class="contact-link-arrow">→</span>
          </a>
        <?php endif; ?>
        <?php if(!empty($profil['cv_url'])): ?>
          <a href="<?= e($profil['cv_url']) ?>" target="_blank" class="contact-link">
            <span class="contact-link-icon">📄</span>
            <div><div class="contact-link-label">Télécharger mon CV</div></div>
            <span class="contact-link-arrow">→</span>
          </a>
        <?php endif; ?>
      </div>
    </div>

    <!-- Formulaire Formspree -->
    <div class="anim-fadeup">

      <!-- Message succès (après redirection Formspree) -->
      <?php if(isset($_GET['success'])): ?>
        <div style="background:rgba(16,185,129,0.1);border:1px solid var(--green);padding:1.5rem;
                    font-family:var(--mono);font-size:0.82rem;color:var(--green);margin-bottom:1rem">
          ✓ Message envoyé ! Je vous répondrai dans les plus brefs délais.
        </div>
      <?php endif; ?>

      <form
        action="<?= e($formspree_url) ?>"
        method="POST"
        style="display:flex;flex-direction:column;gap:0"
      >
        <!-- Redirection après envoi vers la page contact avec ?success -->
        <input type="hidden" name="_next" value="<?= e('https://'.$_SERVER['HTTP_HOST'].'/#contact?success') ?>">
        <!-- Sujet de l'email reçu -->
        <input type="hidden" name="_subject" value="[Portfolio] Nouveau message de contact">
        <!-- Anti-spam honeypot -->
        <input type="text" name="_gotcha" style="display:none">

        <div class="form-field">
          <label>Nom complet</label>
          <input type="text" name="name" class="form-input" required placeholder="Jean Dupont">
        </div>
        <div class="form-field">
          <label>Email</label>
          <input type="email" name="email" class="form-input" required placeholder="jean@exemple.com">
        </div>
        <div class="form-field">
          <label>Objet</label>
          <input type="text" name="subject" class="form-input" placeholder="Proposition de stage">
        </div>
        <div class="form-field">
          <label>Message</label>
          <textarea name="message" class="form-textarea" required placeholder="Bonjour, je vous contacte au sujet de…"></textarea>
        </div>

        <button type="submit" class="btn-primary" style="align-self:flex-start;margin-top:0.5rem">
          Envoyer →
        </button>
      </form>

    </div>
  </div>
</section>
</div>