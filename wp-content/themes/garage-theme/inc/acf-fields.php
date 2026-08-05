<?php
/**
 * ACF field definitions for Garage Custom Theme.
 * Uses acf_add_local_field_group() to register fields programmatically.
 * This file is loaded from functions.php, but the definitions are only added
 * if the Advanced Custom Fields plugin (free or Pro) is active.
 */

if ( function_exists( 'acf_add_local_field_group' ) ) {
    // ------------------------------------------------------------
    // Hero Section fields (used on Front Page)
    // ------------------------------------------------------------
    acf_add_local_field_group( array(
        'key' => 'group_hero_section',
        'title' => 'Hero Section',
        'fields' => array(
            array(
                'key' => 'field_hero_bg_image',
                'label' => 'Background Image',
                'name' => 'hero_bg_image',
                'type' => 'image',
                'return_format' => 'url',
                'preview_size' => 'large',
            ),
            array(
                'key' => 'field_hero_heading',
                'label' => 'Heading',
                'name' => 'hero_heading',
                'type' => 'text',
                'default_value' => 'Welcome to Mirage Garage',
            ),
            array(
                'key' => 'field_hero_subheading',
                'label' => 'Sub‑heading',
                'name' => 'hero_subheading',
                'type' => 'text',
                'default_value' => 'Expert Vehicle Maintenance & Repair',
            ),
            array(
                'key' => 'field_hero_description',
                'label' => 'Description',
                'name' => 'hero_description',
                'type' => 'textarea',
                'default_value' => 'We provide top‑notch mechanical services for all brands.',
            ),
            array(
                'key' => 'field_hero_btn_text',
                'label' => 'Button Text',
                'name' => 'hero_btn_text',
                'type' => 'text',
                'default_value' => 'Our Services',
            ),
            array(
                'key' => 'field_hero_btn_url',
                'label' => 'Button URL',
                'name' => 'hero_btn_url',
                'type' => 'url',
                'default_value' => '#services',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'front-page.php',
                ),
            ),
        ),
        'position' => 'normal',
        'style' => 'default',
        'active' => true,
    ) );

    // ------------------------------------------------------------
    // About Section fields (used on Front Page)
    // ------------------------------------------------------------
    acf_add_local_field_group( array(
        'key' => 'group_about_section',
        'title' => 'About Section',
        'fields' => array(
            array(
                'key' => 'field_about_image',
                'label' => 'Image',
                'name' => 'about_image',
                'type' => 'image',
                'return_format' => 'url',
            ),
            array(
                'key' => 'field_about_exp_years',
                'label' => 'Years of Experience',
                'name' => 'about_exp_years',
                'type' => 'number',
                'default_value' => 15,
                'min' => 0,
                'step' => 1,
            ),
            array(
                'key' => 'field_about_subtitle',
                'label' => 'Subtitle',
                'name' => 'about_subtitle',
                'type' => 'text',
                'default_value' => 'About Us',
            ),
            array(
                'key' => 'field_about_title',
                'label' => 'Title',
                'name' => 'about_title',
                'type' => 'text',
                'default_value' => 'Your Trusted Garage Professionals',
            ),
            array(
                'key' => 'field_about_description',
                'label' => 'Description',
                'name' => 'about_description',
                'type' => 'wysiwyg',
                'default_value' => 'At Mirage Garage, we have been providing top‑tier automotive repair and maintenance services for over 15 years.',
                'toolbar' => 'basic',
                'media_upload' => 0,
            ),
            array(
                'key' => 'field_about_btn_text',
                'label' => 'Button Text',
                'name' => 'about_btn_text',
                'type' => 'text',
                'default_value' => 'Read More',
            ),
            array(
                'key' => 'field_about_btn_url',
                'label' => 'Button URL',
                'name' => 'about_btn_url',
                'type' => 'url',
                'default_value' => '#',
            ),
            array(
                'key' => 'field_about_features',
                'label' => 'Features (Repeater)',
                'name' => 'about_features',
                'type' => 'repeater',
                'sub_fields' => array(
                    array(
                        'key' => 'field_about_feature_text',
                        'label' => 'Feature Text',
                        'name' => 'feature_text',
                        'type' => 'text',
                    ),
                ),
                'layout' => 'row',
                'button_label' => 'Add Feature',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'front-page.php',
                ),
            ),
        ),
        'active' => true,
    ) );

    // ------------------------------------------------------------
    // Services CPT fields (pricing-card design) — tabbed layout
    // ------------------------------------------------------------
    acf_add_local_field_group( array(
        'key'      => 'group_service_cpt',
        'title'    => 'Service Details',
        'position' => 'normal',
        'style'    => 'default',
        'fields'   => array(

            // ── TAB 1: Pricing ──────────────────────────────────
            array(
                'key'   => 'field_service_tab_pricing',
                'label' => 'Pricing',
                'name'  => '',
                'type'  => 'tab',
                'placement' => 'top',
            ),
            array(
                'key'          => 'field_service_tier_label',
                'label'        => 'Tier Label',
                'name'         => 'service_tier_label',
                'type'         => 'text',
                'placeholder'  => 'e.g. 01 / ESSENTIALS',
                'instructions' => 'Short label displayed above the service title (e.g. "01 / ESSENTIALS").',
                'wrapper'      => array( 'width' => '50' ),
            ),
            array(
                'key'         => 'field_service_price_range',
                'label'       => 'Price Range',
                'name'        => 'service_price_range',
                'type'        => 'text',
                'placeholder' => 'e.g. $8,000 – $14,000',
                'instructions'=> 'Full price range shown in large text on the card.',
                'wrapper'     => array( 'width' => '50' ),
            ),
            array(
                'key'         => 'field_service_build_time',
                'label'       => 'Build / Turnaround Time',
                'name'        => 'service_build_time',
                'type'        => 'text',
                'placeholder' => 'e.g. 1–2 WEEK BUILD',
                'instructions'=> 'Displayed beneath the price range in small caps.',
                'wrapper'     => array( 'width' => '50' ),
            ),

            // ── TAB 2: Features ─────────────────────────────────
            array(
                'key'       => 'field_service_tab_features',
                'label'     => 'Features',
                'name'      => '',
                'type'      => 'tab',
                'placement' => 'top',
            ),
            array(
                'key'          => 'field_service_features',
                'label'        => 'Features List',
                'name'         => 'service_features',
                'type'         => 'repeater',
                'layout'       => 'table',
                'button_label' => '+ Add Feature',
                'instructions' => 'Each row = one bullet point on the card. Enable "Highlight" to render the item in gold.',
                'sub_fields'   => array(
                    array(
                        'key'         => 'field_service_feature_text',
                        'label'       => 'Feature',
                        'name'        => 'feature_text',
                        'type'        => 'text',
                        'placeholder' => 'e.g. Paint & wall treatment',
                        'wrapper'     => array( 'width' => '80' ),
                    ),
                    array(
                        'key'           => 'field_service_feature_highlight',
                        'label'         => 'Highlight (gold)',
                        'name'          => 'feature_highlight',
                        'type'          => 'true_false',
                        'default_value' => 0,
                        'ui'            => 1,
                        'wrapper'       => array( 'width' => '20' ),
                    ),
                ),
            ),

            // ── TAB 3: Card Settings ────────────────────────────
            array(
                'key'       => 'field_service_tab_card',
                'label'     => 'Card Settings',
                'name'      => '',
                'type'      => 'tab',
                'placement' => 'top',
            ),
            array(
                'key'           => 'field_service_is_featured',
                'label'         => 'Featured Card (dark style)',
                'name'          => 'service_is_featured',
                'type'          => 'true_false',
                'default_value' => 0,
                'ui'            => 1,
                'instructions'  => 'Enable to apply the dark background "most popular" card style.',
                'wrapper'       => array( 'width' => '50' ),
            ),
            array(
                'key'           => 'field_service_featured_label',
                'label'         => 'Badge Label',
                'name'          => 'service_featured_label',
                'type'          => 'text',
                'default_value' => 'MOST BOOKED',
                'placeholder'   => 'e.g. MOST BOOKED',
                'instructions'  => 'Text shown in the top-right badge. Only visible on the card when "Featured Card" is enabled above.',
                'wrapper'       => array( 'width' => '50' ),
            ),
            array(
                'key'          => 'field_service_btn_text',
                'label'        => 'Button Text',
                'name'         => 'service_btn_text',
                'type'         => 'text',
                'default_value'=> 'Learn More',
                'placeholder'  => 'e.g. START HERE',
                'wrapper'      => array( 'width' => '50' ),
            ),
            array(
                'key'         => 'field_service_btn_url',
                'label'       => 'Button URL',
                'name'        => 'service_btn_url',
                'type'        => 'url',
                'placeholder' => 'Leave blank to use the post permalink',
                'wrapper'     => array( 'width' => '50' ),
            ),
            array(
                'key'           => 'field_service_icon',
                'label'         => 'Icon Class (Font Awesome)',
                'name'          => 'service_icon',
                'type'          => 'text',
                'default_value' => 'fas fa-cogs',
                'placeholder'   => 'e.g., fas fa-wrench',
                'instructions'  => 'Legacy field — kept for backwards compatibility.',
                'wrapper'       => array( 'width' => '50' ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'services',
                ),
            ),
        ),
        'active' => true,
    ) );

    // ------------------------------------------------------------
    // Vehicles CPT fields (image gallery & specs)
    // ------------------------------------------------------------
    acf_add_local_field_group( array(
        'key' => 'group_vehicle_cpt',
        'title' => 'Vehicle Details',
        'fields' => array(
            array(
                'key' => 'field_vehicle_gallery',
                'label' => 'Gallery Images',
                'name' => 'vehicle_gallery',
                'type' => 'gallery',
                'return_format' => 'url',
                'preview_size' => 'medium',
            ),
            array(
                'key' => 'field_vehicle_specs',
                'label' => 'Specifications (Repeater)',
                'name' => 'vehicle_specs',
                'type' => 'repeater',
                'sub_fields' => array(
                    array(
                        'key' => 'field_vehicle_spec_label',
                        'label' => 'Label',
                        'name' => 'spec_label',
                        'type' => 'text',
                    ),
                    array(
                        'key' => 'field_vehicle_spec_value',
                        'label' => 'Value',
                        'name' => 'spec_value',
                        'type' => 'text',
                    ),
                ),
                'layout' => 'row',
                'button_label' => 'Add Spec',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'vehicles',
                ),
            ),
        ),
        'active' => true,
    ) );

    // ------------------------------------------------------------
    // Team CPT fields (role & photo)
    // ------------------------------------------------------------
    acf_add_local_field_group( array(
        'key' => 'group_team_cpt',
        'title' => 'Team Member Details',
        'fields' => array(
            array(
                'key' => 'field_team_role',
                'label' => 'Role / Position',
                'name' => 'team_role',
                'type' => 'text',
            ),
            array(
                'key' => 'field_team_photo',
                'label' => 'Photo',
                'name' => 'team_photo',
                'type' => 'image',
                'return_format' => 'url',
                'preview_size' => 'medium',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'team',
                ),
            ),
        ),
        'active' => true,
    ) );

    // ------------------------------------------------------------
    // Testimonials CPT fields (author & rating)
    // ------------------------------------------------------------
    acf_add_local_field_group( array(
        'key' => 'group_testimonial_cpt',
        'title' => 'Testimonial Details',
        'fields' => array(
            array(
                'key' => 'field_testimonial_author',
                'label' => 'Author Name',
                'name' => 'testimonial_author',
                'type' => 'text',
            ),
            array(
                'key' => 'field_testimonial_rating',
                'label' => 'Rating (1‑5)',
                'name' => 'testimonial_rating',
                'type' => 'number',
                'default_value' => 5,
                'min' => 1,
                'max' => 5,
                'step' => 1,
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'testimonials',
                ),
            ),
        ),
        'active' => true,
    ) );
}
?>
