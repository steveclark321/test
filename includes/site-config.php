<?php
$site = [
    'name' => 'KEANE BUILDER CONSULTING LLC',
    'short_name' => 'KEANE BUILDER',
    'brand_name' => 'KEANE BUILDER CONSULTING',
    'tagline' => 'Construction. Consulting. HVAC.',
    'email' => 'info@keanebuilderconsulting.com',
    'email_href' => 'mailto:info@keanebuilderconsulting.com',
    'phone' => '(728) 231-1659',
    'phone_raw' => '7282311659',
    'phone_href' => 'tel:+17282311659',
    'address_line1' => '3080 Buccaneer Road',
    'address_line2' => 'Lake Worth, FL 33462',
    'address_country' => 'United States',
    'address' => '3080 Buccaneer Road, Lake Worth, FL 33462',
    'city_state' => 'Lake Worth, FL',
    'city_state_long' => 'Lake Worth, Florida',
    'base_url' => 'https://keanebuilder.com',
    'map_embed' => 'https://maps.google.com/maps?q=3080+Buccaneer+Road,+Lake+Worth,+FL+33462&z=15&output=embed',
    'map_link' => 'https://www.google.com/maps/search/?api=1&query=3080+Buccaneer+Road,+Lake+Worth,+FL+33462',
];

$nav_items = [
    ['label' => 'Home', 'href' => '/', 'slug' => 'home'],
    ['label' => 'About', 'href' => '/about', 'slug' => 'about'],
    ['label' => 'Services', 'href' => '/services', 'slug' => 'services'],
    ['label' => 'Gallery', 'href' => '/gallery', 'slug' => 'gallery'],
    ['label' => 'Our Approach', 'href' => '/our-approach', 'slug' => 'approach'],
    ['label' => 'Contact', 'href' => '/contact', 'slug' => 'contact'],
];

$pillars = [
    [
        'id' => 'construction',
        'title' => 'Construction',
        'short' => 'Support for building and construction projects — from early planning through organized project discussions.',
        'image' => '/assets/images/svc-construction.jpg',
        'alt' => 'Commercial construction site work',
    ],
    [
        'id' => 'consulting',
        'title' => 'Consulting',
        'short' => 'Professional consulting for property owners and businesses who need clear guidance and practical next steps.',
        'image' => '/assets/images/svc-consulting.jpg',
        'alt' => 'Project consulting and planning discussion',
    ],
    [
        'id' => 'hvac',
        'title' => 'HVAC',
        'short' => 'HVAC-related consulting and project support for comfort, mechanical systems, and building performance discussions.',
        'image' => '/assets/images/svc-hvac.jpg',
        'alt' => 'HVAC mechanical systems and building equipment',
    ],
];

$services = [
    [
        'id' => 'construction-services',
        'title' => 'Construction Services Support',
        'short' => 'Hands-on guidance for building and construction projects as they move from idea to organized execution discussions.',
        'image' => '/assets/images/svc-construction.jpg',
        'alt' => 'Active commercial construction site',
        'detail' => 'We support clients navigating construction projects — helping organize scope, clarify priorities, and keep building discussions structured from the early stages forward.',
        'involves' => [
            'Discussing construction goals, scope, and constraints',
            'Helping organize project requirements and timelines',
            'Supporting coordination across stakeholders',
            'Clarifying next steps as the project develops',
        ],
    ],
    [
        'id' => 'building-consulting',
        'title' => 'Building & Construction Consulting',
        'short' => 'Clear consulting support for property owners and businesses making building and construction decisions.',
        'image' => '/assets/images/svc-building.jpg',
        'alt' => 'Commercial building construction',
        'detail' => 'Our consulting work helps clients frame the right questions, understand key construction considerations, and approach building decisions with greater clarity.',
        'involves' => [
            'Reviewing project goals, constraints, and priorities',
            'Discussing construction-related considerations in plain language',
            'Organizing the questions that shape early decisions',
            'Providing a structured consulting perspective before major next steps',
        ],
    ],
    [
        'id' => 'hvac-services',
        'title' => 'HVAC Consulting & Support',
        'short' => 'HVAC project discussions covering system considerations, comfort goals, and mechanical planning support.',
        'image' => '/assets/images/svc-hvac.jpg',
        'alt' => 'HVAC equipment and mechanical systems',
        'detail' => 'We help clients think through HVAC-related project needs — from comfort and performance goals to coordinating mechanical considerations within a broader building discussion. When licensed HVAC installation or service work is required, we help you understand when specialists should be involved.',
        'involves' => [
            'Discussing HVAC goals for new builds or upgrades',
            'Helping organize mechanical system questions and priorities',
            'Supporting planning conversations around comfort and efficiency',
            'Connecting project needs with the right next-step specialists when required',
        ],
    ],
    [
        'id' => 'project-planning',
        'title' => 'Project Planning & Coordination',
        'short' => 'Support organizing requirements, priorities, and the moving pieces of a construction or consulting project.',
        'image' => '/assets/images/svc-planning.jpg',
        'alt' => 'Architectural drawings and project planning materials',
        'detail' => 'Effective planning begins with organized information. We help clients gather requirements, align priorities, and establish a practical framework for moving forward.',
        'involves' => [
            'Organizing project information and requirements',
            'Helping sequence planning considerations',
            'Supporting coordination across people involved in the discussion',
            'Identifying what information is needed before next steps',
        ],
    ],
    [
        'id' => 'project-advisory',
        'title' => 'Construction Project Advisory',
        'short' => 'An informed perspective on planning choices, construction considerations, and development decisions.',
        'image' => '/assets/images/svc-advisory.jpg',
        'alt' => 'Active construction site structural work',
        'detail' => 'When decisions carry cost and consequence, a steady advisory conversation matters. We help clients evaluate construction considerations, weigh priorities, and make more informed choices.',
        'involves' => [
            'Discussing construction and development options',
            'Reviewing priorities and practical trade-offs',
            'Supporting clearer decision-making',
            'Helping frame questions for specialists when their input is needed',
        ],
    ],
    [
        'id' => 'development-guidance',
        'title' => 'Building & Development Guidance',
        'short' => 'Guidance for individuals and organizations evaluating building and property development opportunities.',
        'image' => '/assets/images/svc-development.jpg',
        'alt' => 'Modern commercial development and skyline',
        'detail' => 'Whether you are exploring a new build, renovation, HVAC upgrade, or broader development idea, we provide a professional starting point for organizing your thinking.',
        'involves' => [
            'Discussing development concepts at a practical level',
            'Identifying early project considerations',
            'Helping clarify what to evaluate next',
            'Supporting early-stage planning conversations',
        ],
    ],
];

$gallery = [
    [
        'image' => '/assets/images/gallery-01.jpg',
        'alt' => 'Commercial construction site with crew and equipment',
        'category' => 'Construction',
        'title' => 'Commercial Construction',
    ],
    [
        'image' => '/assets/images/gallery-02.jpg',
        'alt' => 'Structural steel construction in progress',
        'category' => 'Construction',
        'title' => 'Structural Work',
    ],
    [
        'image' => '/assets/images/gallery-03.jpg',
        'alt' => 'Modern commercial building exterior',
        'category' => 'Building',
        'title' => 'Modern Development',
    ],
    [
        'image' => '/assets/images/gallery-04.jpg',
        'alt' => 'Architectural drawings and planning materials',
        'category' => 'Consulting',
        'title' => 'Planning & Design Review',
    ],
    [
        'image' => '/assets/images/gallery-05.jpg',
        'alt' => 'Construction workers on a building project',
        'category' => 'Construction',
        'title' => 'Jobsite Coordination',
    ],
    [
        'image' => '/assets/images/gallery-06.jpg',
        'alt' => 'Building mechanical and electrical systems',
        'category' => 'HVAC',
        'title' => 'Building Systems',
    ],
    [
        'image' => '/assets/images/gallery-hvac-01.jpg',
        'alt' => 'HVAC technician working on mechanical equipment',
        'category' => 'HVAC',
        'title' => 'HVAC Systems',
    ],
    [
        'image' => '/assets/images/gallery-hvac-02.jpg',
        'alt' => 'Industrial mechanical piping and HVAC infrastructure',
        'category' => 'HVAC',
        'title' => 'Mechanical Infrastructure',
    ],
    [
        'image' => '/assets/images/gallery-hvac-03.jpg',
        'alt' => 'HVAC ductwork and mechanical installation',
        'category' => 'HVAC',
        'title' => 'Comfort & Air Systems',
    ],
    [
        'image' => '/assets/images/gallery-07.jpg',
        'alt' => 'Completed commercial building facade',
        'category' => 'Building',
        'title' => 'Building Exterior',
    ],
    [
        'image' => '/assets/images/gallery-08.jpg',
        'alt' => 'Contemporary building architecture',
        'category' => 'Consulting',
        'title' => 'Project Perspective',
    ],
    [
        'image' => '/assets/images/construction-site.jpg',
        'alt' => 'Active construction site overview',
        'category' => 'Construction',
        'title' => 'Site Progress',
    ],
];

$selected_work = [
    [
        'client' => 'Davie Shoring Florida',
        'location' => 'Arcadia, Florida',
        'focus' => 'Home Elevation & Foundation',
        'summary' => 'Selected construction and consulting support for Davie Shoring Florida, a home elevation and foundation specialist serving flood-prone communities across the state.',
        'image' => '/assets/images/work-elevation.jpg',
        'alt' => 'Home elevation and foundation construction support in Florida',
        'website' => 'https://homeelevationexperts.com/',
    ],
];

