<?php
/**
 * Template Name: Privacy Policy
 *
 * Privacy information for Checkmate Daily. This template is also served for
 * /privacy-policy/ when a matching WordPress page has not yet been created.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

get_header();
$contact_email = cd_get_public_contact_email();
?>

<main id="cd-main" class="cd-legal-main">
  <div class="container">
    <article class="cd-legal-page" aria-labelledby="cd-privacy-title">
      <header class="cd-legal-hero">
        <div class="cd-legal-eyebrow">Checkmate Daily</div>
        <h1 id="cd-privacy-title">Privacy Policy</h1>
        <p>How we collect, use, and protect information when you use Checkmate Daily.</p>
        <span class="cd-legal-updated">Last updated: 5 December 2026</span>
      </header>

      <div class="cd-legal-content">
        <p>This Privacy Policy applies to the Checkmate Daily website (the “Website”). By using the Website, you acknowledge the practices described below.</p>

        <section>
          <h2>1. Information We Collect</h2>
          <p>We may collect information you choose to provide, including your name, email address, subject, and message when you contact us. If you post a comment, we may also receive the information entered in the comment form.</p>
          <p>Our website and hosting systems may automatically receive technical information such as your IP address, browser and device type, referring page, pages visited, and the date and time of a request. This information is generally used for security, diagnostics, and website performance.</p>
        </section>

        <section>
          <h2>2. How We Use Information</h2>
          <p>We use information to:</p>
          <ul>
            <li>respond to enquiries, news tips, correction requests, and partnership or advertising questions;</li>
            <li>publish and moderate comments or submitted material;</li>
            <li>operate, secure, troubleshoot, and improve the Website;</li>
            <li>prevent spam, abuse, fraud, and other harmful activity; and</li>
            <li>comply with applicable law and protect our rights.</li>
          </ul>
        </section>

        <section>
          <h2>3. Cookies and Local Storage</h2>
          <p>WordPress and enabled website services may use cookies for essential functions, security, login sessions, and comment preferences. The Website also stores your light or dark display preference in your browser’s local storage. You can clear or block cookies and local storage through your browser settings, although some features may not function as intended.</p>
        </section>

        <section>
          <h2>4. Third-Party Services and Links</h2>
          <p>Some pages may contain embedded content or links from services such as YouTube and social media platforms. These providers may collect data, use cookies, or track interaction with their content according to their own privacy policies. We do not control the privacy practices of third-party websites.</p>
        </section>

        <section>
          <h2>5. Sharing of Information</h2>
          <p>We do not sell or rent your personal information. We may share information with hosting, email, security, and other service providers that help us operate the Website; when required by law or a valid legal process; or when reasonably necessary to protect users, the public, or Checkmate Daily.</p>
        </section>

        <section>
          <h2>6. Data Retention and Security</h2>
          <p>We retain information only for as long as reasonably necessary for the purposes described in this Policy, including record-keeping, dispute resolution, security, and legal obligations. We use reasonable administrative and technical safeguards, but no method of online transmission or storage is completely secure.</p>
        </section>

        <section>
          <h2>7. Children’s Privacy</h2>
          <p>The Website is a general-audience chess news service and is not designed to knowingly collect personal information from children. If you believe a child has provided personal information without appropriate consent, please contact us so we can review and, where appropriate, remove it.</p>
        </section>

        <section>
          <h2>8. Your Choices and Rights</h2>
          <p>Depending on applicable law, you may request access to, correction of, or deletion of personal information we hold about you, or object to certain uses. To make a request, email us using the address below. We may need to verify your identity before acting on a request.</p>
        </section>

        <section>
          <h2>9. Changes to This Policy</h2>
          <p>We may update this Privacy Policy from time to time. The revised version will be posted on this page with a new “Last updated” date.</p>
        </section>

        <section>
          <h2>10. Contact Us</h2>
          <p>For privacy questions or requests, contact us at <a href="mailto:<?php echo esc_attr( $contact_email ); ?>"><?php echo esc_html( $contact_email ); ?></a> or through our <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">contact page</a>.</p>
        </section>
      </div>
    </article>
  </div>
</main>

<?php get_footer();
