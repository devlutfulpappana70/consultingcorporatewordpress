<?php
$default_settings = [
    'menu_item' => '',
];
$settings = array_merge($default_settings, $settings);
extract($settings); ?>
<?php if(isset($menu_item) && !empty($menu_item) && count($menu_item)): ?>
    <div class="pxl-language-switcher1">
        <?php foreach ($menu_item as $key => $item):
            $is_active = ($key + 1) == $settings['active'];
            $link_key = $widget->get_repeater_setting_key( 'title', 'value', $key );
            if ( ! empty( $item['link']['url'] ) ) {
                $widget->add_render_attribute( $link_key, 'href', $item['link']['url'] );

                if ( $item['link']['is_external'] ) {
                    $widget->add_render_attribute( $link_key, 'target', '_blank' );
                }

                if ( $item['link']['nofollow'] ) {
                    $widget->add_render_attribute( $link_key, 'rel', 'nofollow' );
                }
            }
            $link_attributes = $widget->get_render_attribute_string( $link_key );
            ?>
            <div class="pxl-language-item <?php echo esc_attr($is_active ? 'active' : ''); ?>">
                <a <?php echo implode( ' ', [ $link_attributes ] ); ?>>
                    <?php echo pxl_print_html($item['text']); ?>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
