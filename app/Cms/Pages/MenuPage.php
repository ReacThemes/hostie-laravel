<?php

namespace App\Cms\Pages;

use App\Cms\F;

/**
 * One menu definition used by BOTH the desktop navbar and the mobile menu.
 * Items can be added, removed and re-ordered in Admin → Menus → Menu Builder.
 */
class MenuPage
{
    public static function definition(): array
    {
        return [
            'label' => 'Menu Builder',
            'icon' => 'heroicon-o-bars-3',
            'sections' => [
                'main' => F::section('Main Menu', [
                    F::repeater('items', 'Menu items (drag to re-order, use the bin to remove)', [
                        F::text('label', 'Menu name'),
                        F::select('type', 'Type', [
                            'link' => 'Simple link',
                            'dropdown' => 'Dropdown (list of links)',
                            'mega' => 'Mega menu (icons + descriptions)',
                            'homes' => 'Home demos (preview images)',
                        ], 'link'),
                        F::url('url', 'Link (used for "Simple link"; dropdowns can leave #)', '#'),
                        F::select('columns', 'Mega menu columns', ['1' => '1', '2' => '2', '3' => '3', '4' => '4'], '4'),
                        F::repeater('children', 'Sub-items (for Dropdown / Mega menu)', [
                            F::text('label', 'Name'),
                            F::url('url', 'Link', '#'),
                            F::text('description', 'Short description (mega menu only)'),
                            F::image('icon', 'Icon (mega menu) or preview image (home demos)'),
                        ], [], ['collapsed' => true]),
                    ], [
                            [
                                'label' => 'Home',
                                'url' => '/',
                                'type' => 'homes',
                                'columns' => '4',
                                'children' => [
                                    [
                                        'label' => 'Home 01',
                                        'url' => '/index-one',
                                        'description' => '',
                                        'icon' => 'assets/images/home/home-1.png',
                                    ],
                                    [
                                        'label' => 'Home 02',
                                        'url' => '/',
                                        'description' => '',
                                        'icon' => 'assets/images/home/home-2.png',
                                    ],
                                    [
                                        'label' => 'Home 03',
                                        'url' => '/index-three',
                                        'description' => '',
                                        'icon' => 'assets/images/home/home-3.png',
                                    ],
                                    [
                                        'label' => 'Home 04',
                                        'url' => '/index-four',
                                        'description' => '',
                                        'icon' => 'assets/images/home/home-4.png',
                                    ],
                                    [
                                        'label' => 'Home 05',
                                        'url' => '/index-five',
                                        'description' => '',
                                        'icon' => 'assets/images/home/home-5.png',
                                    ],
                                    [
                                        'label' => 'Home 06',
                                        'url' => '/index-six',
                                        'description' => '',
                                        'icon' => 'assets/images/home/home-6.png',
                                    ],
                                    [
                                        'label' => 'Home 07',
                                        'url' => '/index-seven',
                                        'description' => '',
                                        'icon' => 'assets/images/home/home-8.png',
                                    ],
                                    [
                                        'label' => 'Home 08',
                                        'url' => '/index-eight',
                                        'description' => '',
                                        'icon' => 'assets/images/home/home-7.png',
                                    ],
                                    [
                                        'label' => 'Home 09',
                                        'url' => '/index-nine',
                                        'description' => '',
                                        'icon' => 'assets/images/home/home-9.png',
                                    ],
                                    [
                                        'label' => 'Home 10',
                                        'url' => '/index-ten',
                                        'description' => '',
                                        'icon' => 'assets/images/home/home-10.png',
                                    ],
                                    [
                                        'label' => 'Home 11',
                                        'url' => '/index-eleven',
                                        'description' => '',
                                        'icon' => 'assets/images/home/home-11.png',
                                    ],
                                ],
                            ],
                            [
                                'label' => 'Pages',
                                'url' => '#',
                                'type' => 'mega',
                                'columns' => '4',
                                'children' => [
                                    [
                                        'label' => 'About Hostie',
                                        'url' => '/about',
                                        'description' => 'Get know about Hostie',
                                        'icon' => 'assets/images/mega-menu/01.svg',
                                    ],
                                    [
                                        'label' => 'Pricing',
                                        'url' => '/pricing',
                                        'description' => 'Hostie provide pro price',
                                        'icon' => 'assets/images/mega-menu/03.svg',
                                    ],
                                    [
                                        'label' => 'Affiliate',
                                        'url' => '/affiliate',
                                        'description' => 'provide detailed explan',
                                        'icon' => 'assets/images/mega-menu/02.svg',
                                    ],
                                    [
                                        'label' => 'Sign Up',
                                        'url' => '/sing-up',
                                        'description' => 'Create content by you',
                                        'icon' => 'assets/images/mega-menu/04.svg',
                                    ],
                                    [
                                        'label' => 'Blog',
                                        'url' => '/blog',
                                        'description' => 'Read Hostie artical',
                                        'icon' => 'assets/images/mega-menu/07.svg',
                                    ],
                                    [
                                        'label' => 'Partner',
                                        'url' => '/partner',
                                        'description' => 'Our partners',
                                        'icon' => 'assets/images/mega-menu/06.svg',
                                    ],
                                    [
                                        'label' => 'Support',
                                        'url' => '/support',
                                        'description' => 'Provide detailed explan',
                                        'icon' => 'assets/images/mega-menu/08.svg',
                                    ],
                                    [
                                        'label' => 'Pricing Package',
                                        'url' => '/pricing-package',
                                        'description' => 'Hostie provide pro price',
                                        'icon' => 'assets/images/mega-menu/03.svg',
                                    ],
                                    [
                                        'label' => 'Business Mail',
                                        'url' => '/business-mail',
                                        'description' => 'Provide detailed explan',
                                        'icon' => 'assets/images/mega-menu/10.svg',
                                    ],
                                    [
                                        'label' => 'Sign In',
                                        'url' => '/sing-in',
                                        'description' => 'Login Account',
                                        'icon' => 'assets/images/mega-menu/09.svg',
                                    ],
                                    [
                                        'label' => 'Blog List',
                                        'url' => '/blog-list',
                                        'description' => 'Read Hostie artical',
                                        'icon' => 'assets/images/mega-menu/07.svg',
                                    ],
                                    [
                                        'label' => 'Maintenance',
                                        'url' => '/maintenance',
                                        'description' => 'We will be soon',
                                        'icon' => 'assets/images/mega-menu/21.svg',
                                    ],
                                    [
                                        'label' => 'Domain Checker',
                                        'url' => '/domain-checker',
                                        'description' => 'Provide detailed explain',
                                        'icon' => 'assets/images/mega-menu/12.svg',
                                    ],
                                    [
                                        'label' => 'Pricing Comparision',
                                        'url' => '/pricing-comparision',
                                        'description' => 'Hostie provide pro price',
                                        'icon' => 'assets/images/mega-menu/03.svg',
                                    ],
                                    [
                                        'label' => 'SSL Certificates',
                                        'url' => '/ssl-certificate',
                                        'description' => 'Our security',
                                        'icon' => 'assets/images/mega-menu/14.svg',
                                    ],
                                    [
                                        'label' => 'Whois',
                                        'url' => '/whois',
                                        'description' => 'Who we are',
                                        'icon' => 'assets/images/mega-menu/05.svg',
                                    ],
                                    [
                                        'label' => 'Blog Grid',
                                        'url' => '/blog-grid',
                                        'description' => 'Read Hostie artical',
                                        'icon' => 'assets/images/mega-menu/07.svg',
                                    ],
                                    [
                                        'label' => 'Black Friday',
                                        'url' => '/black-friday',
                                        'description' => 'Exciting Offer!',
                                        'icon' => 'assets/images/mega-menu/30.png',
                                    ],
                                    [
                                        'label' => 'Contact',
                                        'url' => '/contact',
                                        'description' => 'Contact with Hostie',
                                        'icon' => 'assets/images/mega-menu/16.svg',
                                    ],
                                    [
                                        'label' => 'Payment Method',
                                        'url' => '/payment-method',
                                        'description' => 'Payment Method',
                                        'icon' => 'assets/images/mega-menu/20.svg',
                                    ],
                                    [
                                        'label' => 'Domain Transfer',
                                        'url' => '/domain-transfer',
                                        'description' => 'provide detailed explan',
                                        'icon' => 'assets/images/mega-menu/17.svg',
                                    ],
                                    [
                                        'label' => 'Knowledgebase',
                                        'url' => '/knowledgebase',
                                        'description' => 'Read Hostie article',
                                        'icon' => 'assets/images/mega-menu/11.svg',
                                    ],
                                    [
                                        'label' => 'Blog Details',
                                        'url' => '/blog-details',
                                        'description' => 'Read Hostie artical',
                                        'icon' => 'assets/images/mega-menu/07.svg',
                                    ],
                                    [
                                        'label' => 'Error',
                                        'url' => '/error',
                                        'description' => 'Back to home',
                                        'icon' => 'assets/images/mega-menu/19.svg',
                                    ],
                                ],
                            ],
                            [
                                'label' => 'Hosting',
                                'url' => '#',
                                'type' => 'mega',
                                'columns' => '2',
                                'children' => [
                                    [
                                        'label' => 'Shared Hosting',
                                        'url' => '/shared-hosting',
                                        'description' => 'Manage Shared Hosting',
                                        'icon' => 'assets/images/mega-menu/22.svg',
                                    ],
                                    [
                                        'label' => 'WordPress Hosting',
                                        'url' => '/wordpress-hosting',
                                        'description' => 'WordPress Hosting speed',
                                        'icon' => 'assets/images/mega-menu/23.svg',
                                    ],
                                    [
                                        'label' => 'VPS Hosting',
                                        'url' => '/vps-hosting',
                                        'description' => 'Dedicated resources',
                                        'icon' => 'assets/images/mega-menu/24.svg',
                                    ],
                                    [
                                        'label' => 'Reseller Hosting',
                                        'url' => '/reseller-hosting',
                                        'description' => 'Earn additional revenue',
                                        'icon' => 'assets/images/mega-menu/25.svg',
                                    ],
                                    [
                                        'label' => 'Dedicated Hosting',
                                        'url' => '/dedicated-hosting',
                                        'description' => 'Hosting that gives you tools',
                                        'icon' => 'assets/images/mega-menu/27.svg',
                                    ],
                                    [
                                        'label' => 'Cloud Hosting',
                                        'url' => '/cloud-hosting',
                                        'description' => 'Manage Cloud Hosting',
                                        'icon' => 'assets/images/mega-menu/29.svg',
                                    ],
                                ],
                            ],
                            [
                                'label' => 'Domain',
                                'url' => '#',
                                'type' => 'dropdown',
                                'columns' => '4',
                                'children' => [
                                    [
                                        'label' => 'Domain Checker',
                                        'url' => '/domain-checker',
                                        'description' => '',
                                        'icon' => '',
                                    ],
                                    [
                                        'label' => 'Domain Transfer',
                                        'url' => '/domain-transfer',
                                        'description' => '',
                                        'icon' => '',
                                    ],
                                    [
                                        'label' => 'Domain Resigtration',
                                        'url' => '/domain-register',
                                        'description' => '',
                                        'icon' => '',
                                    ],
                                    [
                                        'label' => 'Whois',
                                        'url' => '/whois',
                                        'description' => '',
                                        'icon' => '',
                                    ],
                                ],
                            ],
                            [
                                'label' => 'Technology',
                                'url' => '#',
                                'type' => 'dropdown',
                                'columns' => '4',
                                'children' => [
                                    [
                                        'label' => 'Technology',
                                        'url' => '/technology',
                                        'description' => '',
                                        'icon' => '',
                                    ],
                                    [
                                        'label' => 'Data Centers',
                                        'url' => '/data-center',
                                        'description' => '',
                                        'icon' => '',
                                    ],
                                    [
                                        'label' => 'Game Details',
                                        'url' => '/game-details',
                                        'description' => '',
                                        'icon' => '',
                                    ],
                                ],
                            ],
                            [
                                'label' => 'Help Center',
                                'url' => '#',
                                'type' => 'dropdown',
                                'columns' => '4',
                                'children' => [
                                    [
                                        'label' => 'FAQ',
                                        'url' => '/faq',
                                        'description' => '',
                                        'icon' => '',
                                    ],
                                    [
                                        'label' => 'Support',
                                        'url' => '/support',
                                        'description' => '',
                                        'icon' => '',
                                    ],
                                    [
                                        'label' => 'Contact',
                                        'url' => '/contact',
                                        'description' => '',
                                        'icon' => '',
                                    ],
                                    [
                                        'label' => 'Knowledgebase',
                                        'url' => '/knowledgebase',
                                        'description' => '',
                                        'icon' => '',
                                    ],
                                    [
                                        'label' => 'Ads Banner',
                                        'url' => '/hosting-offer',
                                        'description' => '',
                                        'icon' => '',
                                    ],
                                ],
                            ],
                        ], ['collapsed' => true]),
                ], 'The same items feed the desktop menu and the mobile menu. Custom pages you mark "Show in menu" are added automatically under their own menu title.'),
            ],
        ];
    }
}
