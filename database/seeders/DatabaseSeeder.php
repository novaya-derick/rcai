<?php

namespace Database\Seeders;

use App\Models\Block;
use App\Models\ContentBlock;
use App\Models\Page;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@rcai.test'],
            ['name' => 'RCAI Admin', 'password' => Hash::make('password-123')]
        );

        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
        foreach (['manage settings', 'manage content', 'manage messages', 'manage users'] as $p) {
            \Spatie\Permission\Models\Permission::findOrCreate($p);
        }
        \Spatie\Permission\Models\Role::findOrCreate('super-admin');
        \Spatie\Permission\Models\Role::findOrCreate('editor')->syncPermissions(['manage content', 'manage messages']);
        $admin->assignRole('super-admin');

        if (Block::count() > 0) {
            Page::syncBuiltInPages();
            ContentBlock::syncFromLegacyIfEmpty();
            $this->seedPosts($admin);

            return; // never overwrite edited content
        }

        foreach ($this->content() as $page => $sections) {
            foreach ($sections as $section => $items) {
                foreach ($items as $i => $item) {
                    Block::create([
                        'page' => $page,
                        'section' => $section,
                        'sort' => ($i + 1) * 10,
                        'title' => $item[0] ?? null,
                        'body' => $item[1] ?? null,
                        'icon' => $item[2] ?? null,
                    ]);
                }
            }
        }

        Page::syncBuiltInPages();
        ContentBlock::syncFromLegacyIfEmpty();
        $this->seedPosts($admin);
    }

    private function seedPosts(User $author): void
    {
        if (Post::count() > 0) {
            return;
        }

        $posts = [
            [
                'title' => 'Climate-Smart Sunflower Trials Begin in Kongwa District',
                'slug' => 'climate-smart-sunflower-trials-kongwa',
                'excerpt' => 'RCAI has launched multi-hectare sunflower demonstration plots in Sejeli Ward to test drought-tolerant varieties with local farmers.',
                'body' => "Our team in Kongwa District has started planting the first seasonal demonstration plots focused on drought-tolerant sunflower varieties.\n\nLocal youth and women farmers are participating in every stage—from soil preparation and water-efficient spacing to post-harvest handling—so they can replicate commercial yields on their own farms.",
                'published_at' => now()->subDays(10),
            ],
            [
                'title' => 'Empowering Rural Women Through Demonstration Farm Plots',
                'slug' => 'empowering-rural-women-demonstration-farms',
                'excerpt' => 'Hands-on agronomy and group mentorship are helping women move from subsistence farming to reliable household income.',
                'body' => "Across the Dodoma Region, rural women provide the majority of agricultural labor yet often lack access to quality seeds and modern irrigation.\n\nThrough RCAI's community-based demonstration hubs, women's farming groups receive practical field training, shared input linkages, and business planning support.",
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Connecting Youth Agripreneurs to Regional Markets in Dodoma',
                'slug' => 'connecting-youth-agripreneurs-dodoma-markets',
                'excerpt' => 'New partnerships with regional buyers and extension specialists are opening reliable market channels for trained youth cohorts.',
                'body' => "Growing a strong harvest is only half of commercial agriculture; reaching fair, dependable buyers is just as critical.\n\nRCAI is partnering with regional off-takers, seed suppliers, and Kongwa District extension officers so graduates of our training cohorts can sell sunflower, maize, and sorghum at competitive market prices.",
                'published_at' => now()->subDays(2),
            ],
        ];

        foreach ($posts as $p) {
            Post::create($p + [
                'user_id' => $author->id,
                'status' => 'published',
            ]);
        }
    }

    /** [title, body, icon] */
    private function content(): array
    {
        return [
            'home' => [
                'hero' => [['Transforming semi-arid farming into sustainable prosperity', 'We equip unemployed youth and marginalized rural women in Kongwa District and the Dodoma Region with climate-smart commercial agriculture skills, resources and market access.']],
                'facts' => [
                    ['80%+', 'of Dodoma and Kongwa residents rely on agriculture'],
                    ['95%', 'of rural women in the region practise subsistence farming'],
                    ['105,001 ha', 'of arable land in Kongwa still untapped for commercial production'],
                    ['100+ ha', 'demonstration hub planned to train local farmers'],
                ],
                'intro' => [['Who we are', "RCAI is a non-profit, community-based organization headquartered in Kongwa District, Dodoma. In Tanzania's semi-arid heartland, we bridge the gap between subsistence farming and profitable, climate-resilient commercial agriculture.\n\nGuided by national priorities and the UN Sustainable Development Goals (SDGs 1, 2 and 8), we help small-scale farmers, especially women and youth, reach food security and build resilient rural communities."]],
                'what' => [
                    ['Demonstration farms', 'Model plots of sunflower, maize and sorghum where farmers learn by doing.', 'field'],
                    ['Climate-smart training', 'Water-efficient irrigation, soil conservation and post-harvest handling.', 'water'],
                    ['Youth and women first', 'Skills, inputs and mentorship to run profitable farm enterprises.', 'sprout'],
                ],
            ],
            'about' => [
                'hero' => [['About RCAI', 'A community-based non-profit turning semi-arid land into sustainable income.']],
                'why' => [['Why we exist', "Agriculture accounts for 70%–82% of employment in rural Tanzania, yet 81% of the rural poor remain trapped in low-yield subsistence farming. Each year, 800,000 to 1.2 million young Tanzanians enter the labor market and fewer than 16% find formal or informal work.\n\nRural women, the backbone of farm labor, face limited access to modern inputs and irrigation technology.\n\nRCAI was founded by Rt. Rev. Yohana Mkavu RB, retired Bishop of the Anglican Church, to turn these challenges into opportunities. Practical demonstration farms and accessible training centers replace unpredictable subsistence habits with proven commercial practice."]],
                'vm' => [
                    ['Our vision', 'A vibrant and empowered rural community, sustainably transformed through modern, inclusive and knowledge-driven agricultural practices.'],
                    ['Our mission', 'To promote inclusive rural development through practical, participatory, community-based agricultural programs that build capacity, improve productivity and support socio-economic resilience, particularly among youth and women.'],
                ],
                'values' => [
                    ['Rural-focused', 'Programs designed around the realities, climate and economy of rural farming communities.', 'field'],
                    ['Stewardship', 'Responsible management of land, water and biodiversity for future generations.', 'water'],
                    ['Accountability and commitment', 'Transparent governance, finances and partnerships, with measurable community impact.', 'check'],
                    ['Creativity and innovation', 'Modern agronomic research, drought-resilient varieties and new farming technology.', 'bulb'],
                    ['Excellence', 'High standards in plots, training and extension, for reliable commercial-grade yields.', 'star'],
                ],
            ],
            'programs' => [
                'hero' => [['Our approach and programs', 'Practical, community-led training that moves farmers from subsistence to surplus.']],
                'approach' => [['Working through trusted community and church networks', 'Lasting change needs local trust. RCAI partners with established religious institutions, particularly local churches, and community networks. By demonstrating commercial farming through trusted institutions first, we speed up buy-in and make sure modern practices are understood, adopted and sustained across surrounding villages.']],
                'steps' => [
                    ['See it work', 'Visit a demonstration plot in the community and watch modern methods grow real crops.'],
                    ['Train hands-on', 'Learn soil preparation, irrigation, post-harvest handling and agribusiness on the plot.'],
                    ['Reach the market', 'Connect to quality seed suppliers, extension experts and regional and national buyers.'],
                ],
                'objectives' => [
                    ['Youth and women empowerment', 'Give marginalized rural women and unemployed youth the skills, inputs and confidence to run profitable farm enterprises.', 'sprout'],
                    ['Food security and income generation', 'Move households from subsistence to surplus using modern agronomy and irrigation.', 'field'],
                    ['Applied agricultural research', 'Work with seed companies, research institutes and agricultural colleges to test drought-tolerant sunflower, maize and sorghum.', 'search'],
                    ['Climate-smart sustainability', 'Build resilience through soil conservation, water harvesting and biodiversity protection.', 'water'],
                    ['Gender equality and social inclusion', 'Remove structural barriers through mentorship, equitable access to resources and inclusive training.', 'people'],
                ],
                'flagship' => [['Flagship project: Semi-Arid Agriculture Resilience Initiative, Kongwa', 'A dedicated Rural Commercial Agriculture Demonstration and Training Center in Kongwa District.']],
                'flagship_items' => [
                    ['Demonstration plots', 'Multi-hectare model farms growing sunflower, maize, sorghum and improved seed varieties.', 'field'],
                    ['Farmer capacity building', 'Training in soil preparation, water-efficient irrigation, post-harvest handling and agribusiness management.', 'water'],
                    ['Market and research linkages', 'Direct links to regional and national markets, quality seed suppliers and extension experts.', 'market'],
                ],
                'crops' => [['Sunflower'], ['Maize'], ['Sorghum'], ['Improved seed varieties']],
                'flagship_note' => [[null, 'The demonstration hub will cover more than 100 ha of the 105,001 ha of arable land in Kongwa District that is still untapped for commercial production.']],
            ],
            'governance' => [
                'hero' => [['Governance and accountability', 'Registered, board-led and guided by written policies.']],
                'intro' => [[null, 'RCAI is registered as a Non-Governmental Organization under the Non-Governmental Organizations Act, No. 24 of 2002 of the United Republic of Tanzania.']],
                'leadership' => [['Leadership', "A Board of Directors oversees RCAI: the Chairperson, Executive Secretary, Treasurer and four members appointed by the General Meeting. The annual General Meeting of members governs the organization.\n\nThe Managing Director leads daily operations, supported by a Programs Coordinator, Project Officer and Accountant."]],
                'policies_head' => [['Institutional policies', 'Seven reviewed policies guide ethical conduct and protect donor confidence:']],
                'policies' => [
                    ['RCAI Governing Charter'],
                    ['Financial Policy and Regulations'],
                    ['Human Resource Management Policy'],
                    ['Monitoring and Evaluation (M&E) Framework'],
                    ['Communication Policy'],
                    ['Anti-Bribery Policy'],
                    ['Child Protection Policy'],
                ],
            ],
            'partner' => [
                'hero' => [['Partner with us', 'Fund, research or build alongside us in Kongwa District.']],
                'ask' => [['$277,400', '(Tsh. 693,500,000) needed for the first start-up phase: site acquisition, infrastructure, irrigation and the first training cohorts.']],
                'options' => [
                    ['Grants and donations', 'Fund training cohorts for women and youth, demonstration plots and climate-smart infrastructure.', 'heart'],
                    ['Research and technical partnerships', 'Run joint field trials with universities, seed producers and agritech innovators.', 'search'],
                    ['Public-private partnerships', 'Work with us under the Kongwa District Council Strategic Plan to grow commercial crop production and rural jobs.', 'people'],
                ],
            ],
            'contact' => [
                'hero' => [['Contact us', 'Write to us about partnerships, training or visits.']],
                'form' => [['Send a message', 'Tell us how you would like to work with RCAI. We will reply as soon as we can.']],
            ],
        ];
    }
}
