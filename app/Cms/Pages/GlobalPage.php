<?php

namespace App\Cms\Pages;

use App\Cms\F;

class GlobalPage
{
    /** Social platforms offered in the Social links list (value = Font Awesome Free icon class). */
    public const SOCIAL_PLATFORMS = [
        'fa-brands fa-facebook-f' => 'Facebook',
        'fa-brands fa-x-twitter' => 'X (Twitter)',
        'fa-brands fa-instagram' => 'Instagram',
        'fa-brands fa-linkedin' => 'LinkedIn',
        'fa-brands fa-youtube' => 'YouTube',
        'fa-brands fa-tiktok' => 'TikTok',
        'fa-brands fa-pinterest-p' => 'Pinterest',
        'fa-brands fa-whatsapp' => 'WhatsApp',
        'fa-brands fa-telegram' => 'Telegram',
        'fa-brands fa-discord' => 'Discord',
        'fa-brands fa-threads' => 'Threads',
        'fa-brands fa-bluesky' => 'Bluesky',
        'fa-brands fa-mastodon' => 'Mastodon',
        'fa-brands fa-reddit-alien' => 'Reddit',
        'fa-brands fa-github' => 'GitHub',
        'fa-brands fa-behance' => 'Behance',
        'fa-brands fa-dribbble' => 'Dribbble',
        'fa-brands fa-medium' => 'Medium',
        'fa-brands fa-twitch' => 'Twitch',
        'fa-brands fa-vimeo-v' => 'Vimeo',
        'fa-brands fa-snapchat' => 'Snapchat',
        'fa-brands fa-tumblr' => 'Tumblr',
        'fa-brands fa-spotify' => 'Spotify',
        'fa-brands fa-skype' => 'Skype',
    ];

    public static function definition(): array
    {
        return [
            'label' => 'Site Settings (Header & Footer)',
            'icon' => 'heroicon-o-cog-6-tooth',
            'sections' => [
                'brand' => F::section('Brand & Logos', [
                    F::text('site_name', 'Site name', 'Hostie'),
                    F::image('logo_light', 'Logo (light / on dark header)', 'assets/images/logo/logo-1.svg'),
                    F::image('logo_dark', 'Logo (dark / on white header)', 'assets/images/logo/logo-4.svg'),
                    F::image('footer_logo', 'Footer logo', 'assets/images/logo/footer__two__logo.svg'),
                    F::text('logo_width', 'Header logo width on desktop (px)', '', ['help' => 'Example: 160. Leave empty to keep the original size.']),
                    F::text('logo_width_mobile', 'Header logo width on mobile (px)', '', ['help' => 'Example: 120. Leave empty to use the desktop width.']),
                    F::text('footer_logo_width', 'Footer logo width (px)', '', ['help' => 'Example: 160. Leave empty to keep the original size.']),
                ], 'Upload your logo, then set how wide it should appear. Height follows automatically.'),

                'menu' => F::section('Menu – New Pages', [
                    F::text('custom_label', 'Menu title for pages you create in Custom Pages', 'More'),
                ], 'Custom pages marked "Show in menu" appear under this menu title.'),

                'seo' => F::section('SEO & Social Sharing', [
                    F::text('site_title', 'Site title (shown before every page title)', 'Hostie - Web Hosting'),
                    F::textarea('description', 'Default meta description', 'Your Ultimate Solution for Web Hosting & WHMCS'),
                    F::text('keywords', 'Meta keywords', 'Hosting, Domain, Transfer, Buy Domain, WHMCS'),
                    F::image('og_image', 'Social sharing image', 'assets/images/banner/banner__two__shape.svg'),
                    F::image('favicon', 'Favicon', 'assets/images/fav.png'),
                ]),

                'blog' => F::section('Blog Labels', [
                    F::text('read_more', '"Read more" button text', 'Read More'),
                    F::text('empty_text', 'Text when there are no posts', 'No posts found.'),
                    F::text('search_placeholder', 'Sidebar search placeholder', 'Enter Keyword'),
                    F::text('categories_title', 'Sidebar categories title', 'Categories'),
                    F::text('recent_title', 'Sidebar recent posts title', 'Recent Post'),
                    F::text('tags_title', 'Sidebar tags title', 'popular tags'),
                ]),

                'tracking' => F::section('Tracking & Scripts', [
                    F::text('meta_pixel_id', 'Meta (Facebook) Pixel ID', '', ['regex' => '/^\d{5,20}$/', 'help' => 'Numbers only, e.g. 123456789012345']),
                    F::text('ga4_id', 'Google Analytics 4 Measurement ID', '', ['regex' => '/^G-[A-Z0-9]{4,15}$/', 'help' => 'Looks like G-XXXXXXXXXX']),
                    F::text('gtm_id', 'Google Tag Manager Container ID', '', ['regex' => '/^GTM-[A-Z0-9]{4,10}$/', 'help' => 'Looks like GTM-XXXXXXX. If you use Tag Manager, add GA4 / Pixel inside it and leave those fields empty to avoid counting visits twice.']),
                    F::text('tiktok_pixel_id', 'TikTok Pixel ID', '', ['regex' => '/^[A-Z0-9]{8,32}$/', 'help' => 'Letters and numbers, e.g. C1A2B3D4E5F6G7H8']),
                    F::textarea('head_code', 'Custom code for the <head>', '', ['rows' => 6, 'mono' => true, 'help' => 'Paste any other script here (Hotjar, Clarity, verification meta tags...). Added to every public page.']),
                    F::textarea('body_code', 'Custom code for the end of <body>', '', ['rows' => 6, 'mono' => true, 'help' => 'Scripts that must load at the bottom of the page, such as a live chat widget.']),
                    F::toggle('exclude_admins', 'Do not track logged-in admins', true, ['help' => 'Keeps your own visits out of the statistics while you are logged in to the admin.']),
                    F::toggle('consent_required', 'Ask visitors for cookie consent before tracking (GDPR)', false, ['help' => 'When on, nothing above loads until the visitor clicks Accept.']),
                    F::text('consent_text', 'Cookie banner text', 'We use cookies to understand how our website is used and to improve your experience.'),
                    F::text('consent_accept', 'Accept button', 'Accept'),
                    F::text('consent_decline', 'Decline button', 'Decline'),
                ], 'Paste your tracking IDs and they load on every public page automatically. Leave a field empty to switch that tracker off. Everything is skipped inside the admin panel.'),

                'email' => F::section('Email Server (SMTP)', [
                    F::toggle('enabled', 'Use these email settings', false, ['help' => 'Off = the site uses the MAIL_ values from the .env file. Turn on after filling in your mailbox details below.']),
                    F::text('host', 'SMTP host', '', ['help' => 'Hostinger: smtp.hostinger.com']),
                    F::text('port', 'SMTP port', '465', ['help' => '465 for SSL, 587 for TLS']),
                    F::select('encryption', 'Encryption', ['ssl' => 'SSL (port 465)', 'tls' => 'TLS (port 587)'], 'ssl'),
                    F::text('username', 'Username (full email address)', ''),
                    ['type' => 'password', 'name' => 'password', 'label' => 'Password', 'default' => '', 'help' => 'Stored encrypted. Leave blank to keep the saved password.'],
                    F::text('from_address', 'Send emails from (address)', '', ['help' => 'Usually the same as the username.']),
                    F::text('from_name', 'Send emails from (name)', 'Hostie'),
                ], 'Your mailbox details so the contact form can send email. After saving, press "Send test email" at the top of this page.'),

                'currency' => F::section('Currency', [
                    F::text('symbol', 'Currency symbol', '$', ['help' => 'Shown before every price on the site, for example $, €, £ or ৳.']),
                    F::text('code', 'Currency code', 'USD'),
                ], 'The site uses one currency. Type prices as plain numbers in every pricing section (for example 499) and the symbol above is added automatically.'),

                'whmcs' => F::section('WHMCS / Billing Connection', [
                    F::text('base_url', 'Your WHMCS URL', 'https://hostie-whmcs.themewant.com', ['help' => 'Example: https://billing.yourdomain.com  (no trailing slash needed)']),
                    F::text('cart_path', 'Domain search / order page', 'cart.php', ['help' => 'WHMCS page that receives domain search, register and transfer requests.']),
                    F::toggle('new_tab', 'Open WHMCS in a new tab after a search', false),
                    F::text('login_path', 'Client login page', 'clientarea.php', ['help' => 'The site\'s Sign In link goes here.']),
                    F::text('register_path', 'Client register page', 'register.php', ['help' => 'The site\'s Sign Up link goes here.']),
                    F::text('reset_path', 'Forgot password page', 'pwreset.php'),
                    F::toggle('live_search', 'Live domain search (show availability and prices on this site)', false, ['help' => 'Turn on only after uploading hostie_domain_check.php and hostie_domain_add.php from the whmcs-files folder to your WHMCS (see the documentation). When off, searches open your WHMCS cart.']),
                ], 'Every domain search, register and transfer form on the site sends visitors here. Sign In, Sign Up and Forgot password also go to your WHMCS. In any link field you can also write {whmcs}/clientarea.php to point a link at your WHMCS.'),

                'header_top' => F::section('Header – Top Bar', [
                    F::text('email', 'Email', 'contact@hostie.com'),
                    F::text('promo_before', 'Promo text (before highlight)', 'Hosting Flash Sale: Starting at'),
                    F::text('promo_highlight', 'Promo highlight', '$2.59/mo'),
                    F::text('promo_after', 'Promo text (after highlight)', 'for a limited time'),
                    F::text('chat_label', 'Live chat label', 'Live Chat'),
                    F::url('chat_url', 'Live chat link', '#'),
                    F::text('login_label', 'Login label', 'Login'),
                ]),

                'header' => F::section('Header – Main', [
                    F::text('button_label', 'Client area button label', 'Client Area'),
                    F::url('button_url', 'Client area button link', '{whmcs}/'),
                    F::toggle('button_new_tab', 'Open button in new tab', true),
                ]),

                'contact_form' => F::section('Contact Form & Email', [
                    F::text('recipient', 'Send contact messages to (email)', '', ['help' => 'REQUIRED: the inbox that should receive messages. If left empty, the "send emails from" address of your email server is used.']),
                    F::text('subject_prefix', 'Email subject prefix', '[Hostie Contact]'),
                    F::textarea('success_message', 'Success message shown to visitor', 'Thank you! Your message has been sent. We will get back to you shortly.'),
                    F::toggle('auto_reply', 'Send the visitor an automatic confirmation email', false),
                    F::textarea('auto_reply_text', 'Confirmation email text', "Hi {name},\n\nThanks for contacting us. We received your message and will reply as soon as possible.\n\n— The team"),
                ], 'Messages are always saved in Admin → Contact Messages, and also emailed to the address below.'),

                'footer' => F::section('Footer', [
                    F::textarea('address', 'Address (one line per row)', "1811 Silverside Rd, Wilmington\nDE 19810, USA"),
                    F::text('phone_label', 'Phone (display)', '+806 (000) 88 99'),
                    F::text('phone_link', 'Phone (dial number)', '8060008899'),
                    F::text('email', 'Email', 'info@example.com'),

                    F::text('col1_title', 'Column 1 title', 'Company'),
                    F::repeater('col1_links', 'Column 1 links', [
                        F::text('label', 'Label'),
                        F::url('url', 'Link'),
                    ], [
                        ['label' => 'About Us', 'url' => '/about'],
                        ['label' => 'News Feed', 'url' => '/blog'],
                        ['label' => 'Contact', 'url' => '/contact'],
                        ['label' => 'Affiliate Program', 'url' => '/affiliate'],
                        ['label' => 'Our Technology', 'url' => '/technology'],
                    ]),

                    F::text('col2_title', 'Column 2 title', 'Hosting'),
                    F::repeater('col2_links', 'Column 2 links', [
                        F::text('label', 'Label'),
                        F::url('url', 'Link'),
                    ], [
                        ['label' => 'Domain Checker', 'url' => '/domain-checker'],
                        ['label' => 'Domain Transfer', 'url' => '/domain-transfer'],
                        ['label' => 'Domain Registration', 'url' => '/domain-register'],
                        ['label' => 'Data Centers', 'url' => '/data-center'],
                        ['label' => 'Whois', 'url' => '/whois'],
                    ]),

                    F::text('newsletter_title', 'Newsletter title', 'Join Our Newsletter'),
                    F::text('newsletter_text', 'Newsletter text', "We'll send you news and offers."),
                    F::text('newsletter_placeholder', 'Newsletter placeholder', 'Enter mail'),

                    F::text('social_title', 'Social title', 'social media'),
                    F::repeater('social', 'Social links (every footer and the mobile menu use this list: add, remove or drag to re-order)', [
                        F::select('icon', 'Platform', self::SOCIAL_PLATFORMS, 'fa-brands fa-facebook-f'),
                        F::url('url', 'Link to your profile'),
                    ], [
                        ['icon' => 'fa-brands fa-facebook-f', 'url' => 'https://www.facebook.com'],
                        ['icon' => 'fa-brands fa-instagram', 'url' => 'https://www.instagram.com'],
                        ['icon' => 'fa-brands fa-linkedin', 'url' => 'https://www.linkedin.com'],
                        ['icon' => 'fa-brands fa-x-twitter', 'url' => 'https://x.com'],
                        ['icon' => 'fa-brands fa-youtube', 'url' => 'https://www.youtube.com'],
                    ]),

                    F::text('copyright', 'Copyright text', '© Copyright {year}. All Rights Reserved.', ['help' => 'Write {year} where the current year should appear; it updates by itself every January.']),
                    F::repeater('payments', 'Payment icons', [
                        F::image('image', 'Icon'),
                    ], [
                        ['image' => 'assets/images/payment/visa.svg'],
                        ['image' => 'assets/images/payment/master-card.svg'],
                        ['image' => 'assets/images/payment/paypal.svg'],
                        ['image' => 'assets/images/payment/american-express.svg'],
                        ['image' => 'assets/images/payment/wise.svg'],
                    ]),
                ]),
            ],
        ];
    }
}
