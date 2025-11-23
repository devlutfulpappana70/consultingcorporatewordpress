<?php
if(isset($settings['process']) && !empty($settings['process'])): ?>
    <div class="pxl-process pxl-process-1">
        <?php foreach ($settings['process'] as $key => $process): ?>
            <div class="pxl--item <?php echo esc_attr($settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
                <div class="pxl--number"><?php echo esc_attr($key+1); ?>.</div>
                <h5 class="pxl--title pxl-empty"><?php echo pxl_print_html($process['title']); ?></h5>
                <div class="pxl--desc pxl-empty"><?php echo pxl_print_html($process['desc']); ?></div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>