<?php
pxl_add_custom_widget(
    array(
        'name' => 'pxl_content_listing',
        'title' => esc_html__('Case Content Listing', 'berich'),
        'icon' => 'eicon-post-list',
        'categories' => array('pxltheme-core'),
        'params' => array(
            'sections' => array(
                array(
                    'name' => 'section_content',
                    'label' => esc_html__('Content', 'berich'),
                    'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                    'controls' => array(
                        array(
                            'name' => 'content_listing',
                            'label' => esc_html__('Content', 'berich'),
                            'type' => \Elementor\Controls_Manager::REPEATER,
                            'controls' => array(
                                array(
                                    'name' => 'image',
                                    'label' => esc_html__('Image', 'berich' ),
                                    'type' => \Elementor\Controls_Manager::MEDIA,
                                ),
                                array(
                                    'name' => 'title',
                                    'label' => esc_html__('Title', 'berich' ),
                                    'type' => \Elementor\Controls_Manager::TEXT,
                                    'label_block' => true,
                                ),
                                array(
                                    'name' => 'sub_title',
                                    'label' => esc_html__('Sub Title', 'berich' ),
                                    'type' => \Elementor\Controls_Manager::TEXT,
                                    'label_block' => true,
                                ),
                                array(
                                    'name' => 'desc',
                                    'label' => esc_html__('Description', 'berich' ),
                                    'type' => \Elementor\Controls_Manager::TEXTAREA,
                                    'rows' => 10,
                                    'show_label' => false,
                                ),
                                array(
                                    'name' => 'btn_link',
                                    'label' => esc_html__('Button Link', 'berich'),
                                    'type' => \Elementor\Controls_Manager::URL,
                                    'label_block' => true,
                                ),
                            ),
                            'title_field' => '{{{ title }}}',
                        ),
                    ),
                ),
                array(
                    'name' => 'section_style',
                    'label' => esc_html__('Style', 'berich' ),
                    'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                    'controls' => array(
                        array(
                            'name' => 'box_color',
                            'label' => esc_html__('Box Color', 'berich' ),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .pxl-content-listing' => 'background-color: {{VALUE}};',
                            ],
                        ),
                        array(
                            'name' => 'gradient_bottom_color',
                            'label' => esc_html__('Gradient Bottom Color', 'berich' ),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .pxl-content-listing1 .pxl--item:last-child::before' => '
                                background-image: -webkit-gradient(linear, left top, left bottom, from({{VALUE}}), to(rgba(255, 255, 255, 0)));
                                background-image: -webkit-linear-gradient(to top, {{VALUE}}, rgba(255, 255, 255, 0));
                                background-image: -moz-linear-gradient(to top, {{VALUE}}, rgba(255, 255, 255, 0));
                                background-image: -ms-linear-gradient(to top, {{VALUE}}, rgba(255, 255, 255, 0));
                                background-image: -o-linear-gradient(to top, {{VALUE}}, rgba(255, 255, 255, 0));
                                background-image: linear-gradient(to top, {{VALUE}}, rgba(255, 255, 255, 0));',
                            ],
                        ),
                    ),
                ),
                berich_widget_animation_settings(),
            ),
        ),
    ),
    berich_get_class_widget_path()
);