<?php

function velocity_allowed_page_blocks($allowed_blocks, $editor_context)
{
    if (
        empty($editor_context->post) ||
        'page' !== $editor_context->post->post_type
    ) {
        return $allowed_blocks;
    }

    return array(
        // name of the allowed blocks
        'velocitycustoms/hero',
        'velocitycustoms/page-intro',
        'velocitycustoms/split-image-text',
        'velocitycustoms/call-to-action',
        'velocitycustoms/meet-the-team',
        'velocitycustoms/informations',
        'velocitycustoms/services-carousel',
        'velocitycustoms/featured-work-carousel',
        'velocitycustoms/services-presentation',
        'velocitycustoms/grid-gallery',
        'velocitycustoms/strips-gallery',
        'velocitycustoms/choose-us',
        'velocitycustoms/interactive-quote-calculator',
        'velocitycustoms/location',
        'velocitycustoms/contact'
    );
}

add_filter(
    'allowed_block_types_all',
    'velocity_allowed_page_blocks',
    10,
    2
);
