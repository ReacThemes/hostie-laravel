<?php

namespace App\Cms\Pages;

use App\Cms\F;

class HomePage
{
    public static function definition(): array
    {
        $quote = 'We are grateful to have found an ideal managed cloud hosting platform for our customers, and look to grow our hosting business through Cloudways.';
        $desc = 'WordPress Hosting gives you speed performance with full of features.';
        $blogDesc = 'We’ll move your first website to Cloud ways from any web host for without breaking your live site hosted on the old host.';
        $moveDesc = 'We’ll move your first website to Cloud ways from any web host for without breaking your live site hosted.';

        return [
            'label' => 'Home Page',
            'icon' => 'heroicon-o-home',
            'sections' => [
                'seo' => F::section('SEO', [
                    F::text('title', 'Page title', 'Home'),
                    F::textarea('description', 'Meta description', ''),
                ]),

                'hero' => F::section('Hero Banner', [
                    F::text('title', 'Title', 'Unleash the Power of Managed Hostic'),
                    F::text('highlight', 'Highlighted words', 'Cloud Hosting'),
                    F::text('btn1_label', 'Button 1 label', 'get started'),
                    F::url('btn1_url', 'Button 1 link', '/pricing'),
                    F::text('btn2_label', 'Button 2 label', 'start free'),
                    F::url('btn2_url', 'Button 2 link', '/pricing-package'),
                    F::image('note_icon', 'Note icon', 'assets/images/banner/cloud--lightning.svg'),
                    F::text('note', 'Note text', '*3-day trial without credit card'),
                    F::image('illustration', 'Main illustration', 'assets/images/banner/two/hero__two__illustration.svg'),
                ]),

                'domain_finder' => F::section('Domain Search', [
                    F::text('placeholder', 'Input placeholder', 'domain.com'),
                    F::text('button', 'Button label', 'Search Domain'),
                    F::text('price_prefix', 'Price prefix', 'only'),
                    F::repeater('tlds', 'Domain extensions', [
                        F::text('name', 'Extension'),
                        F::text('price', 'Price'),
                    ], [
                        ['name' => '.com', 'price' => '8.19'],
                        ['name' => '.net', 'price' => '10.19'],
                        ['name' => '.org', 'price' => '10.19'],
                        ['name' => '.store', 'price' => '12.19'],
                        ['name' => '.info', 'price' => '2.19'],
                    ]),
                ]),

                'services' => F::section('Hosting Services', [
                    F::text('subtitle', 'Sub title', 'Best Hosting'),
                    F::text('title', 'Title', 'Best Hosting Services'),
                    F::textarea('description', 'Description', 'Select your solution and we will help you narrow down our best high-speed options to fit your needs.'),
                    F::text('button_label', 'Button label', 'Learn More'),
                    F::url('button_url', 'Button link', '/pricing'),

                    F::text('main_subtitle', 'Big card – sub title', 'Web Hosting'),
                    F::text('main_title', 'Big card – title', 'Web hosting involves renting server from a hosting provider.'),
                    F::text('main_button_label', 'Big card – button label', 'Learn More'),
                    F::url('main_button_url', 'Big card – button link', '/cloud-hosting'),
                    F::image('main_image', 'Big card – image', 'assets/images/service/two/service__icon_one.svg'),

                    F::repeater('items', 'Service cards', [
                        F::image('icon', 'Icon'),
                        F::text('title', 'Title'),
                        F::textarea('description', 'Description'),
                        F::url('url', 'Link'),
                    ], [
                        ['icon' => 'assets/images/service/two/vps.svg', 'title' => 'VPS Hosting', 'description' => $desc, 'url' => '/vps-hosting'],
                        ['icon' => 'assets/images/service/two/dedicated.svg', 'title' => 'Dedicated Hosting', 'description' => $desc, 'url' => '/dedicated-hosting'],
                        ['icon' => 'assets/images/service/two/email.svg', 'title' => 'Email Hosting', 'description' => $desc, 'url' => '/business-mail'],
                        ['icon' => 'assets/images/service/two/ecommerce.svg', 'title' => 'Eccommerce Hosting', 'description' => $desc, 'url' => '/wordpress-hosting'],
                        ['icon' => 'assets/images/service/two/cloud.svg', 'title' => 'Cloud Hosting', 'description' => $desc, 'url' => '/cloud-hosting'],
                        ['icon' => 'assets/images/service/two/cloud-2.svg', 'title' => 'Reseller Hosting', 'description' => $desc, 'url' => '/reseller-hosting'],
                    ]),
                ]),

                'pricing' => F::section('Pricing Plans', [
                    F::text('title_line1', 'Title – line 1', 'Unleash Online Growth'),
                    F::text('title_line2', 'Title – line 2', 'Not Budgets.'),
                    F::text('description', 'Description', 'shared hosting is the easiest, most economical'),
                    F::text('monthly_label', 'Monthly tab label', 'monthly'),
                    F::text('yearly_label', 'Yearly tab label', 'yearly'),
                    F::text('discount', 'Yearly discount badge', '20% save'),
                    F::text('price_prefix', 'Button text before price', 'Price:'),
                    F::repeater('plans', 'Plans', [
                        F::text('name', 'Plan name'),
                        F::text('description', 'Short description'),
                        F::select('icon', 'Icon style', ['basic' => 'Basic', 'premium' => 'Premium', 'cloud' => 'Cloud'], 'basic'),
                        F::toggle('featured', 'Highlight this plan'),
                        F::text('price_monthly', 'Monthly price'),
                        F::text('price_yearly', 'Yearly price'),
                        F::repeater('features', 'Features', [
                            F::text('text', 'Feature'),
                            F::toggle('included', 'Included', true),
                        ]),
                    ], [
                        [
                            'name' => 'Basic Plan', 'description' => 'Added privacy and security features', 'icon' => 'basic', 'featured' => false,
                            'price_monthly' => '12.36', 'price_yearly' => '144.36',
                            'features' => [
                                ['text' => 'Free Domain (৳9.99 value)', 'included' => true],
                                ['text' => 'Staging Environment', 'included' => true],
                                ['text' => '24/7/365 Support', 'included' => true],
                                ['text' => 'Free Domain (৳9.99 value)', 'included' => false],
                            ],
                        ],
                        [
                            'name' => 'Premium Plan', 'description' => 'Added privacy and security features', 'icon' => 'premium', 'featured' => true,
                            'price_monthly' => '99.36', 'price_yearly' => '1000.36',
                            'features' => [
                                ['text' => '24/7 Real-time Monitoring', 'included' => true],
                                ['text' => 'Regular Security Patching', 'included' => true],
                                ['text' => 'Unlimited Application Installation', 'included' => true],
                                ['text' => 'Free Object Cache Pro', 'included' => true],
                            ],
                        ],
                        [
                            'name' => 'Cloud Startup', 'description' => 'Added privacy and security features', 'icon' => 'cloud', 'featured' => false,
                            'price_monthly' => '55.36', 'price_yearly' => '448.36',
                            'features' => [
                                ['text' => 'Free Object Cache Pro', 'included' => true],
                                ['text' => 'HTTP/2 Enabled Servers', 'included' => true],
                                ['text' => '24/7/365 Support', 'included' => true],
                                ['text' => 'Optimized With Advanced Caches', 'included' => true],
                            ],
                        ],
                    ]),
                ]),

                'cta' => F::section('Call To Action', [
                    F::text('small', 'Small text', 'Need help choosing a plan?'),
                    F::text('title', 'Title', 'Unleash Online Growth Not Budgets.'),
                    F::text('button_label', 'Button label', 'contact us'),
                    F::url('button_url', 'Button link', '/contact'),
                ]),

                'migration' => F::section('Migration Feature', [
                    F::text('subtitle', 'Sub title', 'Best Hosting'),
                    F::text('title', 'Title', 'Have Complete Peace of Mind with Migration'),
                    F::textarea('description', 'Description', $moveDesc),
                    F::repeater('features', 'Features (3 icons are built in)', [
                        F::text('text', 'Text'),
                    ], [
                        ['text' => 'Maximize website loading speed'],
                        ['text' => 'Enjoy optimized performance'],
                        ['text' => 'Reduce website response times'],
                    ], ['max' => 3]),
                    F::image('image', 'Image', 'assets/images/hosting/hosting__feature.svg'),
                ]),

                'testimonials' => F::section('Testimonials', [
                    F::text('subtitle', 'Sub title', 'Testimonials'),
                    F::text('title', 'Title', 'Featured Client Stories'),
                    F::textarea('description', 'Description', 'We’re honored and humbled by the great feedback we receive from our customers on a daily basis.'),
                    F::image('quote_icon', 'Quote icon', 'assets/images/icon/quote__white.svg'),
                    F::repeater('items', 'Testimonials', [
                        F::textarea('quote', 'Quote'),
                        F::select('rating', 'Stars', ['1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5'], '5'),
                        F::image('avatar', 'Author photo'),
                    ], [
                        ['quote' => $quote, 'rating' => '5', 'avatar' => 'assets/images/author/author__one.png'],
                        ['quote' => $quote, 'rating' => '5', 'avatar' => 'assets/images/author/author__two.png'],
                        ['quote' => $quote, 'rating' => '5', 'avatar' => 'assets/images/author/author__three.png'],
                        ['quote' => $quote, 'rating' => '5', 'avatar' => 'assets/images/author/author__four.png'],
                    ]),
                ]),

                'security' => F::section('Security Feature', [
                    F::image('image', 'Image', 'assets/images/hosting/hosting__feature__two.png'),
                    F::text('subtitle', 'Sub title', 'feature'),
                    F::text('title', 'Title', 'Advanced Security Features'),
                    F::textarea('description', 'Description', $moveDesc),
                    F::repeater('features', 'Feature list', [
                        F::text('text', 'Text'),
                    ], [
                        ['text' => 'Get unlimited SSL security certificates'],
                        ['text' => 'Protect your website from DDoS attacks'],
                        ['text' => 'Secure your files with automatic backups.'],
                    ]),
                    F::text('button_label', 'Button label', 'get started'),
                    F::url('button_url', 'Button link', '/pricing'),
                ]),

                'blog' => F::section('Latest Blog', [
                    F::text('subtitle', 'Sub title', 'our blog'),
                    F::text('title', 'Title', 'Latest Blog'),
                    F::textarea('description', 'Description', $blogDesc),
                    F::repeater('posts', 'Posts', [
                        F::image('image', 'Thumbnail'),
                        F::text('category', 'Category'),
                        F::text('date', 'Date'),
                        F::text('title', 'Title'),
                        F::url('url', 'Link'),
                        F::text('author', 'Author name'),
                        F::text('author_role', 'Author role'),
                        F::image('author_image', 'Author photo'),
                    ], [
                        ['image' => 'assets/images/blog/blog-1.png', 'category' => 'Web Hosting', 'date' => '19 Sep, 2023', 'title' => 'Attentive was born in 2015 help sales teams VPS hosting', 'url' => '/blog-details', 'author' => 'Mack jon', 'author_role' => 'Developer & Web serenity', 'author_image' => 'assets/images/author/author__one.png'],
                        ['image' => 'assets/images/blog/blog-2.png', 'category' => 'Web Hosting', 'date' => '19 Sep, 2023', 'title' => 'Attentive was born in 2015 help sales teams VPS hosting', 'url' => '/blog-details', 'author' => 'Ahmad Eamin', 'author_role' => 'Developer', 'author_image' => 'assets/images/author/author__two.png'],
                        ['image' => 'assets/images/blog/blog-3.png', 'category' => 'Web Hosting', 'date' => '19 Sep, 2023', 'title' => 'Attentive was born in 2015 help sales teams VPS hosting', 'url' => '/blog-details', 'author' => 'Samira Khan', 'author_role' => 'Digital Marketer', 'author_image' => 'assets/images/author/author__four.png'],
                    ]),
                    F::text('cta_text', 'Bottom text', 'Looking for a Hosting solution?'),
                    F::text('cta_button', 'Bottom button label', 'Contac Us'),
                    F::url('cta_url', 'Bottom button link', '/contact'),
                ]),

                'brands' => F::section('Trusted By / Brands', [
                    F::text('before', 'Text before number', 'Hosting solutions trusted by the owners of'),
                    F::text('number', 'Highlighted number', '2,800,000'),
                    F::text('after', 'Text after number', 'domains.'),
                    F::text('rating', 'Rating label', 'Excellent'),
                    F::image('rating_image', 'Rating stars', 'assets/images/brand/review-star.svg'),
                    F::text('reviews', 'Reviews text', '954 reviews on'),
                    F::image('reviews_logo', 'Reviews logo', 'assets/images/brand/trust-pilot.svg'),
                    F::repeater('logos', 'Brand logos', [
                        F::image('image', 'Logo'),
                        F::url('url', 'Link'),
                    ], array_map(fn ($n) => ['image' => "assets/images/brand/0$n.svg", 'url' => '#'], [1, 2, 3, 4, 5, 6, 7, 8, 1])),
                ]),
            ],
        ];
    }
}
