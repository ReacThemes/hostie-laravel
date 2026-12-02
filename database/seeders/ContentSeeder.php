<?php

namespace Database\Seeders;

use App\Models\CustomPage;
use App\Models\Post;
use Illuminate\Database\Seeder;

/** Starter blog posts and pages taken from the template's demo content. */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        if (Post::count() === 0) {
            $this->posts();
        }
        if (CustomPage::count() === 0) {
            $this->pages();
        }
    }

    private function body(): string
    {
        $p = [
            'Collaboratively pontificate bleeding edge resources with inexpensive methodologies globally initiate multidisciplinary compatible architectures pidiously repurpose leading edge growth strategies with just in time web readiness communicate timely meta services',
            'Lorem ipsum dolor sit amet consectetur adipisicing elit. Ipsa dolorum officia iure, culpa nesciunt omnis voluptas libero hic dicta vitae nulla quisquam modi deserunt, voluptatibus reprehenderit non ipsum exercitationem maxime cum! Veniam quaerat, incidunt odio sunt voluptatum nostrum quod dolorem et iusto magni, laborum ut a atque voluptatibus voluptates corrupti consequatur? Neque tempora totam blanditiis doloribus omnis ducimus consequuntur quod ipsum repellat iure, in molestiae magnam quia! Ullam natus illo, voluptates nemo fuga laboriosam distinctio nisi consequuntur quia aut repudiandae delectus cumque officia ab minima suscipit voluptate ea velit hic sint quas dignissimos autem qui earum! Incidunt iure inventore qui.',
            'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Explicabo repellat vero dicta velit, doloribus, fugit exercitationem sapiente quibusdam voluptatibus deserunt quasi alias ducimus corrupti Lorem ipsum dolor sit amet..',
            'Lorem ipsum dolor sit amet consectetur adipisicing elit. Quod aliquid perferendis magni nihil beatae, delectus recusandae minus sequi molestiae iste, perspiciatis expedita amet suscipit? Consequatur accusantium sed voluptatem et nulla dicta tempora. Error numquam earum, adipisci quod, placeat voluptatibus similique sunt quis saepe omnis itaque. Vero saepe eius iste, veritatis voluptas tenetur, porro repellat rem, quia fugiat ad sunt architecto amet expedita. Quibusdam recusandae adipisci ipsa tenetur, nostrum quasi ut veritatis et rerum! Amet odio nam animi adipisci reprehenderit nostrum repellat labore dignissimos. Tenetur distinctio possimus veritatis quasi unde rem nesciunt maiores vel eveniet id! Eveniet deserunt atque molestiae alias!',
            'Gravida maecenas lobortis suscipit mus sociosqu convallis, mollis vestibulum donec aliquam risus sapien ridiculus, nulla sollicitudin eget in venenatis. Tortor montes platea iaculis posuere per mauris, eros porta blandit curabitur ullamcorper varius nostra ante risus egestas.',
            'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Qui facere architecto obcaecati quam temporibus aut sunt, perferendis mollitia nisi, vel hic nostrum? Numquam eos autem vel rem minima sint natus, voluptatem voluptatum quia nulla fugiat reprehenderit porro, harum fuga? Neque explicabo voluptatem expedita consectetur in, sunt nisi non id doloremque.',
        ];

        return '<p>'.$p[0].'</p>'
            .'<p>'.$p[1].'</p>'
            .'<blockquote><p>'.$p[2].'</p></blockquote>'
            .'<h3>Building smart business solution for you</h3>'
            .'<p>'.$p[3].'</p>'
            .'<ul><li>How will activities traditional manufacturing</li><li>All these digital and projects aim to enhance</li><li>I monitor my software that takes screenshots</li><li>Laoreet dolore niacin sodium glutimate</li><li>Minim veniam sodium glutimate nostrud</li></ul>'
            .'<p>'.$p[4].'</p>';
    }

    private function posts(): void
    {
        $authors = [
            ['Mack jon', 'Developer & Web serenity', 'assets/images/author/author__one.png'],
            ['Ahmad Eamin', 'Developer', 'assets/images/author/author__two.png'],
            ['Zent jon', 'Developer', 'assets/images/author/author__three.png'],
            ['Samira Khan', 'Digital Marketer', 'assets/images/author/author__four.png'],
        ];

        $items = [
            ['Expanding Horizons: Announcing the Availability of 13 New Data Center', 'Web Hosting', 'blog-post-details.jpg', ['Hosting', 'Service']],
            ['Introducing Edge Page Caching, Argo Smart Routing and More', 'Cloud Hosting', 'blog-list-2.png', ['Cloud', 'Hosting']],
            ['Attentive was born in 2015 help sales teams VPS hosting', 'Web Hosting', 'post-2.jpg', ['Vps', 'Hosting']],
            ['WooCommerce vs Shopify: Ecommerce Face-off (2023 Comparison)', 'Web Hosting', 'blog-list-1.png', ['Ecommerce', 'Service']],
            ['How to Add Product Tags, Attributes, and Categories to WooCommerce', 'Cloud Hosting', 'blog-list-3.png', ['Ecommerce', 'Cloud']],
            ['Attentive was born in 2015 help sales teams reseller hosting', 'Web Hosting', 'post-1.jpg', ['Reseller', 'Hosting']],
            ['Why managed cloud hosting is the best choice for growing stores', 'Cloud Hosting', 'post-3.jpg', ['Cloud', 'Growth']],
            ['Attentive was born in 2015 help sales teams shared hosting', 'Web Hosting', 'blog-post-details.jpg', ['Service', 'Hosting']],
            ['Five ways to speed up your WordPress website today', 'Web Hosting', 'blog-list-2.png', ['Wordpress', 'Speed']],
            ['A simple guide to domain transfers without downtime', 'Domains', 'post-2.jpg', ['Domain', 'Transfer']],
            ['What an SSL certificate does for your visitors and your SEO', 'Security', 'blog-list-1.png', ['Ssl', 'Security']],
            ['Dedicated servers explained: when should you upgrade?', 'Web Hosting', 'blog-list-3.png', ['Dedicated', 'Hosting']],
        ];

        foreach ($items as $i => [$title, $category, $image, $tags]) {
            [$name, $role, $avatar] = $authors[$i % count($authors)];
            Post::create([
                'title' => $title,
                'excerpt' => 'Cloudways is excited to announce the addition 16 new data centers Consisting of '.strtolower($category).' improvements.',
                'content' => $this->body(),
                'image' => 'assets/images/blog/'.$image,
                'category' => $category,
                'tags' => $tags,
                'author_name' => $name,
                'author_role' => $role,
                'author_image' => $avatar,
                'status' => 'published',
                'published_at' => now()->subDays(count($items) - $i),
            ]);
        }
    }

    private function pages(): void
    {
        $notice = '<p><em>This is placeholder text. Replace it in Admin → Custom Pages with your own content.</em></p>';

        CustomPage::create([
            'title' => 'Terms of Use',
            'slug' => 'terms-of-use',
            'subtitle' => 'The rules for using our website and services.',
            'content' => $notice.'<h3>1. Using our services</h3><p>Describe how customers may use your services.</p><h3>2. Payments and refunds</h3><p>Describe your billing and refund policy.</p>',
            'status' => 'published',
        ]);

        CustomPage::create([
            'title' => 'Privacy Policy',
            'slug' => 'privacy-policy',
            'subtitle' => 'How we collect and use your information.',
            'content' => $notice.'<h3>Information we collect</h3><p>Describe the data you collect.</p><h3>How we use it</h3><p>Describe how you use and protect it.</p>',
            'status' => 'published',
        ]);
    }
}
