<?php

/*
|--------------------------------------------------------------------------
| RCAI content schema
|--------------------------------------------------------------------------
| Describes every editable section of the public site. The dashboard builds
| its forms from this file and the public pages read the same sections.
|
| type  : single = one block (text), list = many blocks (cards, steps...)
| fields: which inputs the editor shows (title, body, icon, image)
*/

return [

    'icons' => [
        'field' => 'Sunflower field',
        'water' => 'Water drop',
        'sprout' => 'Sprout',
        'check' => 'Check mark',
        'bulb' => 'Idea / innovation',
        'star' => 'Star',
        'search' => 'Research',
        'people' => 'People',
        'market' => 'Market',
        'heart' => 'Grants / heart',
    ],

    'pages' => [

        'home' => [
            'label' => 'Home',
            'route' => '/',
            'sections' => [
                'hero' => ['label' => 'Hero banner', 'type' => 'single', 'fields' => ['title', 'body'], 'help' => 'Main headline and lead paragraph.'],
                'facts' => ['label' => 'Key facts (numbers)', 'type' => 'list', 'fields' => ['title', 'body'], 'help' => 'Title = the number (e.g. 80%+), Text = description.'],
                'intro' => ['label' => 'Who we are', 'type' => 'single', 'fields' => ['title', 'body'], 'help' => 'Separate paragraphs with a blank line.'],
                'what' => ['label' => 'What we do (cards)', 'type' => 'list', 'fields' => ['title', 'body', 'icon', 'image']],
            ],
        ],

        'about' => [
            'label' => 'About',
            'route' => '/about',
            'sections' => [
                'hero' => ['label' => 'Page header', 'type' => 'single', 'fields' => ['title', 'body']],
                'why' => ['label' => 'Why we exist', 'type' => 'single', 'fields' => ['title', 'body'], 'help' => 'Separate paragraphs with a blank line.'],
                'vm' => ['label' => 'Vision and mission', 'type' => 'list', 'fields' => ['title', 'body']],
                'values' => ['label' => 'Core values (cards)', 'type' => 'list', 'fields' => ['title', 'body', 'icon', 'image']],
            ],
        ],

        'programs' => [
            'label' => 'Programs',
            'route' => '/programs',
            'sections' => [
                'hero' => ['label' => 'Page header', 'type' => 'single', 'fields' => ['title', 'body']],
                'approach' => ['label' => 'Community approach', 'type' => 'single', 'fields' => ['title', 'body']],
                'steps' => ['label' => 'Farmer journey (steps)', 'type' => 'list', 'fields' => ['title', 'body']],
                'objectives' => ['label' => 'Strategic objectives (cards)', 'type' => 'list', 'fields' => ['title', 'body', 'icon', 'image']],
                'flagship' => ['label' => 'Flagship project intro', 'type' => 'single', 'fields' => ['title', 'body']],
                'flagship_items' => ['label' => 'Flagship project (cards)', 'type' => 'list', 'fields' => ['title', 'body', 'icon', 'image']],
                'crops' => ['label' => 'Crops (tags)', 'type' => 'list', 'fields' => ['title']],
                'flagship_note' => ['label' => 'Flagship closing note', 'type' => 'single', 'fields' => ['body']],
            ],
        ],

        'governance' => [
            'label' => 'Governance',
            'route' => '/governance',
            'sections' => [
                'hero' => ['label' => 'Page header', 'type' => 'single', 'fields' => ['title', 'body']],
                'intro' => ['label' => 'Registration statement', 'type' => 'single', 'fields' => ['body']],
                'leadership' => ['label' => 'Leadership', 'type' => 'single', 'fields' => ['title', 'body']],
                'policies_head' => ['label' => 'Policies intro', 'type' => 'single', 'fields' => ['title', 'body']],
                'policies' => ['label' => 'Policies (list)', 'type' => 'list', 'fields' => ['title']],
            ],
        ],

        'partner' => [
            'label' => 'Partner',
            'route' => '/partner',
            'sections' => [
                'hero' => ['label' => 'Page header', 'type' => 'single', 'fields' => ['title', 'body']],
                'ask' => ['label' => 'Funding ask', 'type' => 'single', 'fields' => ['title', 'body'], 'help' => 'Title = amount, Text = what it covers.'],
                'options' => ['label' => 'Ways to partner (cards)', 'type' => 'list', 'fields' => ['title', 'body', 'icon', 'image']],
            ],
        ],

        'contact' => [
            'label' => 'Contact',
            'route' => '/contact',
            'sections' => [
                'hero' => ['label' => 'Page header', 'type' => 'single', 'fields' => ['title', 'body']],
                'form' => ['label' => 'Message form intro', 'type' => 'single', 'fields' => ['title', 'body']],
            ],
        ],
    ],

    // Site-wide settings, grouped. type: text | textarea
    'settings' => [
        'General' => [
            'site_name' => ['Site name (nav brand)', 'text', 'RCAI'],
            'site_title' => ['Site title (browser title)', 'text', 'Rural Commercial Agriculture Initiative (RCAI) | Kongwa, Dodoma'],
            'tagline' => ['Tagline', 'text', 'Growing commercial, climate-smart farming in rural Tanzania'],
            'meta_description' => ['Meta description (SEO)', 'textarea', 'RCAI is a non-profit in Kongwa District, Dodoma, Tanzania, equipping youth and rural women with climate-smart commercial agriculture skills.'],
        ],
        'Color palette' => [
            'color_primary' => ['Primary (header, footer, buttons, sidebar)', 'color', '#254d32'],
            'color_accent' => ['Accent (highlights, call-to-action)', 'color', '#f2b705'],
            'color_background' => ['Page background', 'color', '#f3f5ec'],
            'color_surface' => ['Cards and alternate sections', 'color', '#e5ead6'],
            'color_text' => ['Text', 'color', '#1c2a1e'],
        ],
        'Contact details' => [
            'phone' => ['Phone (with country code)', 'text', '+255 763 540 356'],
            'whatsapp' => ['WhatsApp number (with country code)', 'text', '+255 763 540 356'],
            'email_primary' => ['Primary email (also receives form messages)', 'text', 'info@crai.or.tz'],
            'email_secondary' => ['Secondary email', 'text', 'yohana.mkavu@gmail.com'],
            'address' => ['Head office address', 'textarea', 'Mbande Village (near the New Bus Stand, Dodoma–Dar es Salaam Road), Sejeli Ward, Kongwa District, Dodoma Region, Tanzania'],
            'address_short' => ['Short address (footer)', 'text', 'Mbande Village, Sejeli Ward, Kongwa District, Dodoma'],
            'po_box' => ['Postal address', 'text', 'P.O. Box 1337, Dodoma, Tanzania'],
            'contact_person' => ['Contact person', 'text', 'Rt. Rev. Yohana Mkavu RB'],
            'contact_person_role' => ['Contact person role', 'text', 'Founder and Pioneer, Rural Commercial Agriculture Initiative (RCAI)'],
        ],
        'Footer and call to action' => [
            'cta_title' => ['Call-to-action band text', 'text', 'Want to support a program?'],
            'cta_button' => ['Call-to-action button label', 'text', 'Partner with us'],
            'footer_title' => ['Footer heading', 'text', 'Rural Commercial Agriculture Initiative'],
            'footer_about' => ['Footer description', 'textarea', 'A non-profit helping rural youth and women in Kongwa District and the Dodoma Region move from subsistence to commercial, climate-smart farming.'],
            'sdg_tags' => ['SDG tags (label + optional link)', 'tags', 'SDG 1, SDG 2, SDG 8'],
            'copyright' => ['Copyright line', 'text', 'Rural Commercial Agriculture Initiative (RCAI). Registered NGO under Act No. 24 of 2002, Tanzania.'],
        ],
    ],

    'topics' => ['Partnership', 'Donation', 'Training', 'Research collaboration', 'Other'],
];
