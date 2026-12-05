<?php
/**
 * About page (slug "about"). Shows the page content from the editor,
 * then the "Our Team" section. Team members are set in cd_get_team_members()
 * in functions.php.
 */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
$team = cd_get_team_members();
?>
<main id="cd-main"><div class="container"><div class="cd-content-wrap">
<div class="cd-main-col">
<?php while ( have_posts() ) : the_post(); ?>
<article class="cd-single">
  <div class="cd-single-header"><h1 class="cd-single-title"><?php the_title(); ?></h1></div>
  <div class="cd-single-content"><?php the_content(); ?></div>

  <?php if ( ! empty( $team ) ) : ?>
  <section class="cd-team" aria-labelledby="cd-team-title">
    <h2 id="cd-team-title" class="cd-team-title">Our Team</h2>
    <div class="cd-team-grid">
      <?php foreach ( $team as $member ) : ?>
      <div class="cd-team-card">
        <?php if ( ! empty( $member['photo'] ) ) : ?>
          <img class="cd-team-photo" src="<?php echo esc_url( $member['photo'] ); ?>" alt="<?php echo esc_attr( $member['name'] ); ?>" width="300" height="300" loading="lazy">
        <?php endif; ?>
        <div class="cd-team-body">
          <h3 class="cd-team-name"><?php echo esc_html( $member['name'] ); ?></h3>
          <?php if ( ! empty( $member['role'] ) ) : ?>
            <div class="cd-team-role"><?php echo esc_html( $member['role'] ); ?></div>
          <?php endif; ?>
          <?php if ( ! empty( $member['bio'] ) ) : ?>
            <p class="cd-team-bio"><?php echo wp_kses( $member['bio'], array( 'a' => array( 'href' => true, 'target' => true, 'rel' => true ) ) ); ?></p>
          <?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>
</article>
<?php endwhile; ?>
</div><?php get_sidebar(); ?></div></div></main>
<?php get_footer();
