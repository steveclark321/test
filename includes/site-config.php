<?php
$site = [
    'name' => 'KEANE BUILDER CONSULTING LLC',
    'short_name' => 'KEANE BUILDER',
    'tagline' => 'Building Better Decisions. Creating Stronger Foundations.',
    'email' => 'info@keanebuilderconsulting.com',
    'email_href' => 'mailto:info@keanebuilderconsulting.com',
    'address_line1' => '3080 Buccaneer Road',
    'address_line2' => 'Lake Worth, FL 33462',
    'address_country' => 'United States',
    'address' => '3080 Buccaneer Road, Lake Worth, FL 33462',
    'base_url' => 'https://keanebuilderconsulting.com',
    'map_embed' => 'https://maps.google.com/maps?q=3080+Buccaneer+Road,+Lake+Worth,+FL+33462&z=15&output=embed',
];

$nav_items = [
    ['label' => 'Home', 'href' => '/', 'slug' => 'home'],
    ['label' => 'About', 'href' => '/about', 'slug' => 'about'],
    ['label' => 'Services', 'href' => '/services', 'slug' => 'services'],
    ['label' => 'Our Approach', 'href' => '/our-approach', 'slug' => 'approach'],
    ['label' => 'Contact', 'href' => '/contact', 'slug' => 'contact'],
];

$services = [
    [
        'id' => 'building-consulting',
        'title' => 'Building & Construction Consulting',
        'short' => 'General guidance and consulting support for building and construction-related matters.',
        'image' => '/assets/images/svc-building.jpg',
        'alt' => 'Commercial building construction consultation',
        'detail' => 'A professional sounding board for building and construction-related questions, helping clients clarify priorities and better understand the considerations that may shape a project.',
        'involves' => [
            'Discussing project goals and constraints',
            'Clarifying construction-related considerations',
            'Helping organize key project questions',
            'Providing a structured consulting perspective',
        ],
    ],
    [
        'id' => 'project-planning',
        'title' => 'Project Planning & Coordination',
        'short' => 'Support with organizing project requirements, understanding priorities, and coordinating project considerations.',
        'image' => '/assets/images/svc-planning.jpg',
        'alt' => 'Architectural planning and project coordination',
        'detail' => 'Planning support focused on organizing requirements, aligning priorities, and creating a clearer framework for how a project discussion can move forward.',
        'involves' => [
            'Reviewing project information and requirements',
            'Helping sequence key planning considerations',
            'Supporting coordination across stakeholders',
            'Identifying information needed for next steps',
        ],
    ],
    [
        'id' => 'project-advisory',
        'title' => 'Construction Project Advisory',
        'short' => 'A professional perspective on project planning, construction considerations, and development decisions.',
        'image' => '/assets/images/svc-advisory.jpg',
        'alt' => 'Construction project advisory discussion',
        'detail' => 'Advisory conversations intended to help clients evaluate construction considerations and make more informed decisions as a project takes shape.',
        'involves' => [
            'Discussing development and construction options',
            'Reviewing priorities and potential trade-offs',
            'Supporting decision-making with clear perspective',
            'Helping frame questions for specialists when needed',
        ],
    ],
    [
        'id' => 'development-guidance',
        'title' => 'Building & Development Guidance',
        'short' => 'Guidance for individuals and organizations evaluating building and property development opportunities.',
        'image' => '/assets/images/svc-development.jpg',
        'alt' => 'Modern building and property development',
        'detail' => 'Guidance for clients exploring building and property development opportunities who need a thoughtful, organized place to begin their project conversation.',
        'involves' => [
            'Discussing development concepts at a high level',
            'Identifying practical project considerations',
            'Helping clarify what to evaluate next',
            'Supporting early-stage planning conversations',
        ],
    ],
    [
        'id' => 'project-review',
        'title' => 'Project Review & Assessment',
        'short' => 'An organized approach to reviewing project information, requirements, and construction-related considerations.',
        'image' => '/assets/images/svc-review.jpg',
        'alt' => 'Project information review and assessment',
        'detail' => 'A structured review of available project information to help clients better understand requirements, open questions, and construction-related considerations.',
        'involves' => [
            'Reviewing documents and project details provided',
            'Organizing key findings and open questions',
            'Highlighting areas that may need further attention',
            'Preparing clearer next-step recommendations',
        ],
    ],
    [
        'id' => 'admin-support',
        'title' => 'Construction Administration Support',
        'short' => 'Consulting support for administrative coordination and project-related documentation.',
        'image' => '/assets/images/svc-admin.jpg',
        'alt' => 'Construction administration and documentation support',
        'detail' => 'Consulting support focused on administrative coordination and organizing project-related documentation so discussions stay clear and well structured.',
        'involves' => [
            'Helping organize project-related documentation',
            'Supporting administrative coordination',
            'Clarifying information needed from stakeholders',
            'Maintaining a clear record of discussion points',
        ],
    ],
];
