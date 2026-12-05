# Checkmate Daily — Developer Handover

**Website:** https://checkmatedaily.com  
**Source:** https://github.com/shonaaton/checkmate-daily  
**Primary branch:** `main`  
**Documentation updated:** 5 December 2026

## 1. Project context

Checkmate Daily is a chess news and media publication covering Indian and international chess, tournaments, ratings, live broadcasts, videos and daily puzzles. The repository contains a custom, classic WordPress theme, not an entire WordPress installation or a React/Next.js application. PHP templates render pages server-side; CSS and vanilla JavaScript/jQuery provide the presentation and interactions. Posts, taxonomies, menus, media, widgets, users and site settings reside in WordPress and its database, not in Git.

The design is a responsive editorial magazine: dark header, blue accents, serif headlines (Playfair Display) and sans-serif body text (Source Sans 3). Retain the site's identity, mobile usability, editorial readability and existing URLs unless a change is specifically approved.

## 2. Access and local setup

Request separate, appropriately scoped access from the site owner: GitHub repository, WordPress staging dashboard, hosting/deployment mechanism, staging database/media backup, and any relevant plugin configuration. Never place credentials, database dumps or production configuration in this repository.

1. Clone the repository: `git clone https://github.com/shonaaton/checkmate-daily.git`.
2. Set up a local or staging WordPress installation using a PHP/database environment compatible with the live installation. Confirm actual PHP and WordPress versions with the hosting administrator.
3. Place the theme folder at `wp-content/themes/checkmate-daily/`. Activate through **Appearance → Themes** on staging.
4. Import a sanitized copy of production content and media, or create representative test posts. Configure the required plugins and menus to match production.
5. Use **Settings → Permalinks** to save rewrite rules if testing new routes or after initial activation. Avoid flushing rules on every request.
6. Open the WordPress site URL. There is no npm build, Composer installation or standalone dev server required by the theme itself.

The repository does not include hosting details, deployment automation, installed plugin inventory or WordPress configuration. Verify those separately before publishing updates.

## 3. File map

| File | Responsibility |
| --- | --- |
| `functions.php` | Theme setup, enqueued assets, post types, taxonomies, SEO, image helpers, editor persistence guards, contact handling, AJAX, external data, widgets and caching |
| `style.css` | Main stylesheet, design tokens, responsive layouts, dark mode and page-specific styles |
| `header.php` | Logo, navigation, search, social links, theme switcher, breaking-news ticker |
| `footer.php` | Footer navigation, state links, policy links, back-to-top control |
| `index.php` | Magazine homepage, stories, sections and homepage pagination |
| `archive.php` | Category and location archives, content cards and infinite scrolling |
| `single.php` | Individual news article, reading progress, article content and related content |
| `sidebar.php` | Sidebar widgets, state links, recommendations and affiliate promotions |
| `page.php` | Standard WordPress pages |
| `page-news.php` | News hub and dynamic category aggregation |
| `page-chess-in.php` | Indian chess hub and filters |
| `page-world.php` | World chess hub |
| `page-broadcasts.php` | Live Lichess broadcasts |
| `page-videos.php` | Video media hub page template |
| `archive-cd_video.php` / `single-cd_video.php` | Video archive and individual player pages |
| `page-contact.php` | Contact information and form |
| `page-privacy-policy.php` / `page-terms-and-conditions.php` | Dedicated legal-page templates |
| `taxonomy-chess_state.php` | Delegates to the general archive template |
| `search.php` / `404.php` | Search results and not-found view |
| `assets/js/main.js` | Frontend interactions (navigation, theme mode, AJAX and scrolling) |
| `assets/js/editor-guard.js` | WordPress editor protection for saved SEO metadata and featured images |
| `assets/js/puzzle.js` | Puzzle-board rendering code; confirm actual loading before editing, as the widget also has inline JS in `functions.php` |
| `assets/css/additional.css` | Supplemental CSS; not enqueued by the current theme setup. Check how or whether production applies it before relying on it |
| `tests/` | Standalone PHP and JavaScript regression tests for SEO/editor behavior |

## 4. Content model and routes

| Content type | WordPress identifier | Route / usage |
| --- | --- | --- |
| News articles | `post` | Standard WordPress post permalink |
| News categories | `category` | `/category/{slug}/` |
| Indian states | `chess_state` | `/chess-in/{state-slug}/` |
| Countries | `chess_country` | `/chess-news/{country-slug}/` |
| Events | `cd_event` | `/events/`; custom fields `event_date` (YYYY-MM-DD), `event_location` |
| Videos | `cd_video` | `/videos/` archive; `/video/{slug}/` individual video |
| Video playlists | `video_playlist` | Groups videos, including Shorts |
| News hub | Page template: News Hub | `/news/` |
| India hub | Page template: Indian Chess News Hub | `/chess-news-india/` is linked in header/footer |
| World hub | Page template: World Chess News Hub | Verify configured page slug (template filename suggests `/world/`) |
| Live broadcasts | Page template: Live Broadcasts | Verify configured page slug (typically `/broadcasts/`) |
| Contact | Contact Page | `/contact/` (also recognizes `/contact-us/`) |
| Privacy | Privacy Policy | `/privacy-policy/` |
| Terms | Terms and Conditions | `/terms-and-conditions/` (also recognizes `/terms/` and `/terms-conditions/`) |

Format categories used in current code include `blitz-rating`, `rapid-rating`, `classical-rating`, `chess960`, `fide-rating`, `announcements` and `news`. Check existing database terms before creating or renaming any categories. The older README references `classical` and `/chess-news-india/{state}/`; current code uses `classical-rating` and registers `chess_state` with `chess-in`. Confirm all live canonical links and redirects before changing slugs. A WordPress Page at `/videos/` can overlap the video archive; inspect routing before changing either.

Both location taxonomies support hierarchy and REST/Gutenberg editing. Adding a new state, country or category usually belongs in WordPress rather than a new PHP template.

## 5. Common changes

| Requested change | Starting point |
| --- | --- |
| Publish or update a news story | Posts → Add New/Edit, select category, relevant state/country, featured image, SEO fields |
| Update the logo | Appearance → Customize → Site Identity (custom logo) |
| Rearrange navigation | Appearance → Menus, assign Primary Navigation; edit `cd_fallback_nav()` in `header.php` only for fallback behavior |
| Modify homepage sections/cards | `index.php` and `style.css` |
| Change header/footer layout | `header.php`, `footer.php`, `style.css` |
| Adjust site-wide colors or fonts | CSS variables in `style.css`; font enqueue in `functions.php` |
| Change article layout | `single.php` and relevant styles |
| Change sidebar/widgets | Appearance → Widgets; `sidebar.php`; widget registration in `functions.php` |
| Edit affiliate promotions | `sidebar.php`; retain sponsored link attributes |
| Change location filtering | `page-chess-in.php`, `archive.php`, `cd_ajax_filter()` and `assets/js/main.js` |
| Edit contact behavior | `page-contact.php`, `cd_handle_contact_form()` and related email helpers |
| Update privacy or terms text | Dedicated policy templates, then review footer links and current business practices |
| Add another static page | Create a WordPress page; use `page.php` by default or add an explicit page template for custom layout |
| Edit SEO behavior | `cd_get_seo_meta()`, canonical/schema helpers and `cd_inject_seo()`; review Yoast integration first |

The contact address default is `checkmatedailychess@gmail.com`. The recipient defaults to the WordPress administrator email with a public-address fallback; both have filters for customization. Verify mail delivery on staging rather than assuming WordPress can send mail.

## 6. Integrations and dynamic features

- **YouTube:** `@CheckmateDailyChess`; video feed imports into `cd_video` using `cd_sync_youtube_videos()`, an hourly WP-Cron event and a visit-triggered fallback with a transient lock. The theme uses YouTube thumbnails and oEmbed; review channel configuration before switching it.
- **Lichess:** `page-broadcasts.php` fetches top broadcasts via cURL; the daily puzzle widget uses the Lichess API, a one-hour transient and inline frontend JS. External calls can fail; preserve useful fallback states.
- **Yoast SEO:** Theme fallback SEO is designed to avoid duplicating Yoast's output when Yoast is active. Custom registry/REST/editor guards preserve SEO values through editor saves, including duplicated posts. Do not remove these helpers casually.
- **Featured images:** Shared image helpers handle selected images, attachments, content fallbacks and migrated upload URLs. Separate editor guards protect selected thumbnail persistence. Use `cd_render_post_image()` for consistent card rendering where appropriate.
- **Caching:** The header ticker is cached for five minutes and homepage hero preload data for ten. Relevant post saves invalidate these transients. The theme's `CD_VERSION` constant versions frontend assets; bump it when changing shipped CSS/JS as appropriate. WordPress theme metadata has a separate version in `style.css`; keep release versioning consistent.
- **Newsletter:** The current `cd_newsletter_signup()` handler validates the address and returns a success message but does not itself persist subscriptions or connect a mailing service. Confirm whether another production integration exists before advertising functional subscriptions.
- **Social links and affiliates:** Header/social settings and sponsorship destinations are in templates. Confirm owner approval for changes.

## 7. Implementation principles

- Use normal WordPress hooks and template hierarchy; reuse existing `cd_` helpers instead of creating duplicate systems. Keep appropriate escaping, sanitization, nonce checks and permissions in new code.
- Use `home_url()`, `get_permalink()`, and `get_term_link()` instead of hardcoding the production domain for internal links.
- Keep templates mobile-friendly, keyboard-accessible, and compatible with light and dark modes. Prefer shared CSS classes and tokens over repeated inline styles.
- Keep editor-side behavior intact: test featured images, Yoast fields and locations after save/reload. Avoid modifying database records directly for routine content management.
- Keep changes narrowly scoped, review existing edits before starting, and do not remove unrelated work. Avoid switching themes or updating plugins directly on production during routine development.

## 8. Current checkout and release status

At the time of this handover the working tree contains existing edits to header, footer, functions, contact template and stylesheet, plus new privacy and terms templates. These should be preserved and reviewed as pending local work; their presence does not prove they are published on the live site. The `CD_VERSION` constant currently reads `2.1.29`, while `style.css` declares theme version `1.1.5` and the older README refers to v2.0.

See [CHANGE_CHECKLIST.md](CHANGE_CHECKLIST.md) for the development, testing and hand-off workflow.
