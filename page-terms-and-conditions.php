<?php
/**
 * Template Name: Terms and Conditions
 *
 * Terms governing use of Checkmate Daily. This template is also served for
 * /terms-and-conditions/ when a matching WordPress page does not exist.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

get_header();
$contact_email = cd_get_public_contact_email();
?>

<main id="cd-main" class="cd-legal-main">
  <div class="container">
    <article class="cd-legal-page" aria-labelledby="cd-terms-title">
      <header class="cd-legal-hero">
        <div class="cd-legal-eyebrow">Checkmate Daily</div>
        <h1 id="cd-terms-title">Terms &amp; Conditions</h1>
        <p>The rules that apply when you access or use Checkmate Daily.</p>
        <span class="cd-legal-updated">Last updated: 5 December 2026</span>
      </header>

      <div class="cd-legal-content">
        <p>These Terms &amp; Conditions (“Terms”) govern your access to and use of the Checkmate Daily website (the “Website”). By using the Website, you agree to these Terms. If you do not agree, please do not use the Website.</p>

        <section>
          <h2>1. About the Website</h2>
          <p>Checkmate Daily publishes chess news, tournament information, ratings updates, videos, commentary, and related editorial content. Content is provided for general information and may be updated, corrected, or removed without notice.</p>
        </section>

        <section>
          <h2>2. Acceptable Use</h2>
          <p>You agree not to:</p>
          <ul>
            <li>use the Website for unlawful, fraudulent, abusive, or harmful purposes;</li>
            <li>attempt to gain unauthorised access to the Website, its server, accounts, or data;</li>
            <li>introduce malware, interfere with security, or disrupt the Website’s operation;</li>
            <li>scrape, reproduce, republish, or commercially exploit Website content without permission, except as allowed by law; or</li>
            <li>impersonate another person or submit content that infringes another person’s rights.</li>
          </ul>
        </section>

        <section>
          <h2>3. Intellectual Property</h2>
          <p>Unless otherwise stated, the Website’s original articles, graphics, branding, layout, and other content are owned by or licensed to Checkmate Daily and are protected by applicable intellectual-property laws. You may share links to our pages and quote brief extracts with clear attribution. Any broader reproduction, adaptation, distribution, or commercial use requires prior written permission.</p>
          <p>Names, logos, images, videos, and other third-party material remain the property of their respective owners and are used where licensed, permitted, credited, or otherwise allowed by law.</p>
        </section>

        <section>
          <h2>4. User Submissions</h2>
          <p>If you send us a news tip, photograph, correction, comment, or other material, you confirm that you have the right to provide it and that it is accurate to the best of your knowledge. You grant Checkmate Daily a non-exclusive, worldwide, royalty-free licence to review, edit, reproduce, and publish submitted material for our editorial and promotional purposes, unless we agree otherwise in writing.</p>
          <p>We may moderate, reject, or remove submissions at our discretion. Please do not send confidential information unless we have expressly agreed to receive it confidentially.</p>
        </section>

        <section>
          <h2>5. Accuracy and Corrections</h2>
          <p>We aim to provide accurate and timely information, but chess results, ratings, schedules, links, and other details may change or contain errors. You should verify important information with the relevant organiser, federation, or official source. Please report suspected errors through our <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">contact page</a>.</p>
        </section>

        <section>
          <h2>6. Third-Party Content and Links</h2>
          <p>The Website may link to or embed third-party websites and services. We do not control and are not responsible for their availability, accuracy, security, content, or practices. A link or embed does not necessarily imply endorsement.</p>
        </section>

        <section>
          <h2>7. Disclaimer</h2>
          <p>The Website and its content are provided on an “as is” and “as available” basis. To the fullest extent permitted by law, we make no warranties that the Website will always be available, uninterrupted, secure, error-free, or suitable for a particular purpose. Editorial content does not constitute legal, financial, medical, or other professional advice.</p>
        </section>

        <section>
          <h2>8. Limitation of Liability</h2>
          <p>To the fullest extent permitted by applicable law, Checkmate Daily and its contributors will not be liable for indirect, incidental, special, or consequential loss arising from your use of, or inability to use, the Website or reliance on its content. Nothing in these Terms excludes liability that cannot lawfully be excluded.</p>
        </section>

        <section>
          <h2>9. Privacy</h2>
          <p>Our collection and use of personal information are described in our <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a>.</p>
        </section>

        <section>
          <h2>10. Changes and Availability</h2>
          <p>We may modify these Terms or change, suspend, or discontinue any part of the Website at any time. Updated Terms take effect when posted on this page. Continued use of the Website after an update means you accept the revised Terms.</p>
        </section>

        <section>
          <h2>11. Governing Law</h2>
          <p>These Terms are governed by the laws of India. Subject to applicable law, courts in Kolkata, West Bengal will have jurisdiction over disputes relating to these Terms or the Website.</p>
        </section>

        <section>
          <h2>12. Contact Us</h2>
          <p>For questions about these Terms or permission to use our content, email <a href="mailto:<?php echo esc_attr( $contact_email ); ?>"><?php echo esc_html( $contact_email ); ?></a>.</p>
        </section>
      </div>
    </article>
  </div>
</main>

<?php get_footer();
