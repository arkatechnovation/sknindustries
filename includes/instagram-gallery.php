<?php
require_once __DIR__ . '/instagram.php';
$instagramPosts = [];
$instagramProfile = false;
try {
    $stmt = skn_instagram_query($con, "SELECT instagram_url, cover_image, caption, is_video FROM instagram_posts WHERE status='published' ORDER BY display_order, id DESC");
    $result = mysqli_stmt_get_result($stmt);
    while ($post = mysqli_fetch_assoc($result)) {
        $path = skn_instagram_image_path($post['cover_image']);
        $url = skn_instagram_url($post['instagram_url']);
        if ($path && is_file($path) && $url) {
            $post['instagram_url'] = $url;
            $instagramPosts[] = $post;
        }
        if (count($instagramPosts) === 12) { break; }
    }
    mysqli_stmt_close($stmt);
    $stmt = skn_instagram_query($con, 'SELECT profile_url FROM instagram_settings WHERE id=1');
    $settings = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    $instagramProfile = skn_instagram_url($settings['profile_url'] ?? '', true);
} catch (Throwable $e) {
    // A missing migration or unavailable table must not break the homepage.
    $instagramPosts = [];
    error_log('Instagram gallery unavailable.');
}
if ($instagramPosts):
?>
<section class="instagram-journey" aria-labelledby="instagram-journey-title">
  <div class="instagram-journey__inner">
    <header class="instagram-journey__heading">
      <span class="instagram-journey__eyebrow"><i class="fa-brands fa-instagram" aria-hidden="true"></i> Behind the packaging</span>
      <h2 id="instagram-journey-title">Follow our Journey On Social Media Platforms.</h2>
      <p>Stay connected with our latest updates, innovations and activities.</p>
      <nav class="instagram-journey__socials" aria-label="Follow SKN Industries on social media">
        <a class="instagram-journey__social instagram-journey__social--instagram" href="https://www.instagram.com/skn__industries/" target="_blank" rel="noopener noreferrer" aria-label="Instagram (opens in a new tab)" title="Instagram">
          <i class="fa-brands fa-instagram" aria-hidden="true"></i>
        </a>
        <a class="instagram-journey__social instagram-journey__social--facebook" href="https://www.facebook.com/sknindustries/" target="_blank" rel="noopener noreferrer" aria-label="Facebook (opens in a new tab)" title="Facebook">
          <i class="fa-brands fa-facebook-f" aria-hidden="true"></i>
        </a>
        <a class="instagram-journey__social instagram-journey__social--linkedin" href="https://www.linkedin.com/company/sknindustries/?viewAsMember=true" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn (opens in a new tab)" title="LinkedIn">
          <i class="fa-brands fa-linkedin-in" aria-hidden="true"></i>
        </a>
      </nav>
    </header>
    <div class="instagram-journey__grid">
      <?php foreach ($instagramPosts as $post): ?>
      <a class="instagram-journey__post" href="<?= skn_instagram_escape($post['instagram_url']) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= skn_instagram_escape($post['caption'] !== '' ? 'View on Instagram: ' . $post['caption'] : 'View post on Instagram') ?>">
        <div class="instagram-journey__image">
          <img src="admin/home/instagram/<?= skn_instagram_escape($post['cover_image']) ?>" alt="<?= skn_instagram_escape($post['caption'] ?: 'Latest update from our packaging team') ?>" width="960" height="960" loading="lazy" decoding="async">
          <span class="instagram-journey__badge" aria-hidden="true"><i class="fa-brands fa-instagram"></i></span>
          <?php if ($post['is_video']): ?><span class="instagram-journey__play" aria-hidden="true"><i class="fa-solid fa-play"></i></span><?php endif; ?>
          <span class="instagram-journey__overlay" aria-hidden="true">View on Instagram <i class="fa-solid fa-arrow-up-right-from-square"></i></span>
        </div>
        <?php if ($post['caption'] !== ''): ?><p class="instagram-journey__caption"><?= skn_instagram_escape($post['caption']) ?></p><?php endif; ?>
      </a>
      <?php endforeach; ?>
    </div>
    <?php if ($instagramProfile): ?><div class="instagram-journey__footer"><a href="<?= skn_instagram_escape($instagramProfile) ?>" target="_blank" rel="noopener noreferrer" class="instagram-journey__all"><i class="fa-brands fa-instagram" aria-hidden="true"></i> VIEW ALL POSTS <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div><?php endif; ?>
  </div>
</section>
<script src="assets/js/instagram-gallery.js" defer></script>
<?php endif; ?>
