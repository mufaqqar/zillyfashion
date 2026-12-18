<?php get_header(); ?>
<div class="zk-content zk-container" style="text-align:center">
  <div class="zk-eyebrow">404 — PAGE NOT FOUND</div>
  <h1 style="font-size:clamp(40px,6vw,72px)">A little detour</h1>
  <p>The page you are looking for may have moved.</p>
  <a class="zk-button" href="<?php echo esc_url(home_url('/')); ?>">Back to home<?php echo zk_icon('arrow'); ?></a>
</div>
<?php get_footer(); ?>
