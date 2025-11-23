<div class="pxl-project-info1 <?php echo esc_attr($settings['style']); ?>">
    <?php if(isset($settings['items']) && !empty($settings['items']) && count($settings['items'])): ?>
        <?php foreach ($settings['items'] as $key => $value):
            $label = isset($value['label']) ? $value['label'] : '';
            $content = isset($value['content']) ? $value['content'] : ''; ?>
            <div class="pxl--item">
                <?php if(!empty($label)) : ?>
                    <label><?php echo esc_attr($label); ?></label>
                <?php endif; ?>
                <?php if(!empty($content)) : ?>
                    <span><?php echo pxl_print_html($content); ?></span>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>