<?php

if (!function_exists('ophir_get_image_alt_text')) {
	function ophir_get_image_alt_text(?int $image_id ): string
	{
		if(empty($image_id)){
			return '';
		}

		return trim( strip_tags( get_post_meta( $image_id, '_wp_attachment_image_alt', true ) ));
//		$image_meta = wp_get_attachment_metadata( $image_id );
//		return $image_meta['image_meta']['alt'] ?? '';
	}
}
if (!function_exists('ophir_get_image_url')) {
	function ophir_get_image_url(?int $image_id, string $size = 'full'): string
	{
		if(empty($image_id)){
			return '';
		}

		$image_url = wp_get_attachment_image_url($image_id, $size);

		if (!$image_url) {
			return '';
		}

		return $image_url;

	}
}


if (!function_exists('ophir_query_post')) {
    function ophir_query_post($arg): array
    {
        return query_posts($arg);
    }
}


if (!function_exists('ophir_format_post_date')) {
    function ophir_format_post_date($date, $format = 'j M, Y'): string
    {
        $timestamp = strtotime($date);
        if ($timestamp === -1) {
            return "";
        }
       return date($format, $timestamp);
    }
}


if (!function_exists('ophir_get_reading_time')) {
    function ophir_get_reading_time($content): string
    {
        $word_count = str_word_count( strip_tags( $content ) );
        $reading_time = ceil($word_count / 200);

        if ($reading_time == 1) {
            $timer = " mins read";
        } else {
            $timer = " mins read";
        }
        return $reading_time . $timer;
    }
}



if (!function_exists('ophir_get_primary_category')) {
    function ophir_get_primary_category($post_id): object|array|null
    {
        $primary_category_id = yoast_get_primary_term_id('category', $post_id);
        if ($primary_category_id) {
            return get_category($primary_category_id);
        }
        $categories = wp_get_post_categories($post_id);

        if (count($categories) === 1) {
            return get_category($categories[0]);
        }

        // TODO: find child category
        return get_category($categories[count($categories) -1]);

    }
}

if (!function_exists('ophir_get_wpforms_shortcode_by_id')) {
	function ophir_get_wpforms_shortcode_by_id($form_id): string
	{
		if(empty($form_id)){
			return '';
		}
		return  '[wpforms id="'.$form_id . '"]';

	}
}

if (!function_exists('ophir_get_clickpoint_by_id')) {
	function ophir_get_clickpoint_by_id($form_id): string
	{
		if(empty($form_id)){
			return '';
		}
		return  'flyout-form-'.$form_id;

	}
}


if (!function_exists('ophir_get_yoast_title_from_post_id')) {
    function ophir_get_yoast_title_from_post_id($post_id): string
    {
        $yoast_title = get_post_meta($post_id, '_yoast_wpseo_title', true);
        $title = strstr($yoast_title, '%%', true);
        if (empty($title)) {
            $title = get_the_title($post_id);
        }
        return $title;

    }
}

/**
 * Displays a cta button.
 *
 *
 * @param array $args {
 *     Optional. Array of cta arguments.
 *
 *     @type string             $cta_type                   Type is link|flyout_form|video|none.
 *     @type array              $cta_button                 CTA link element. eg url, target, title.
 *     @type int|string         $cta_button_form_id         CTA flyout form. eg wpform_ID.
 *     @type string             $cta_button_text            CTA text.
 *     @type string             $cta_video_type             Type is video_upload|vimeo_url.
 *     @type string             $cta_preview_image          Preview image url of video_upload.
 *     @type string             $cta_video_upload           Preview video url of video_upload.
 *     @type string             $cta_vimeo_url              Vimeo URL.
 *     @type string             $before                     Text|Html before the cta markup. Default empty.
 *     @type string             $after                      Text|Html after the cta markup. Default empty.
 *     @type boolean            $is_button                  Is the cta a button with hover animation.
 *     @type boolean            $is_show_title              Is showing cta text.
 *     @type boolean            $is_force_use_button_text   Is force using button cta text instead.
 *     @type string             $title_before               Text|html before the cta text. Default empty.
 *     @type string             $title_after                Text|html after the cta text. Default empty.
 *     @type string             $cta_attr                   CTA attributes. eg class.
 * }
 * @return void
 */
if (!function_exists('ophir_render_cta_button')) {
	function ophir_render_cta_button(array $args): void
	{
		$defaults = array(
			'cta_type'                        => 'none',
			'cta_button'                      => [],
			'cta_button_form_id'              => 0,
			'cta_button_text'                 => '',
			'cta_video_type'                  => '',
			'cta_preview_image'               => '',
			'cta_video_upload'                => '',
			'cta_vimeo_url'                   => '',
			'before'                          => '',
			'after'                           => '',
			'is_button'                       => true,
			'is_show_title'                   => true,
			'is_force_use_button_text'        => false,
			'title_before'                    => '',
			'title_after'                     => '',
			'cta_attr'                        =>  '',
		);

		$args = wp_parse_args( $args, $defaults );
		$args = (object) $args;

		if($args->cta_type === 'none'){
			echo '';
			return;
		}

		$should_render = false;

		if( ($args->cta_type === 'flyout_form' && !empty($args->cta_button_form_id)) ||
		    ($args->cta_type === 'link' && isset($args->cta_button['url'])) ||
		    ($args->cta_type === 'video' && (!empty($args->cta_video_upload) || !empty($args->cta_vimeo_url)))
		){
			$should_render = true;
		}

		if(!$should_render){
			echo '';
			return;
		}

		$cta_text = '';
		$cta_attrs = [];

		if($args->cta_type === 'link'){
			$cta_attrs = [
				'href'                 => $args->cta_button['url'],
                'target'               => $args->cta_button['target']
			];
			$cta_text =  $args->is_force_use_button_text ? $args->cta_button_text : $args->cta_button['title'];
		}
		if($args->cta_type === 'flyout_form'){
			$cta_attrs = [
				'data-button-trigger'  => 'true',
				'data-target'          => '#'.ophir_get_clickpoint_by_id($args->cta_button_form_id) ?? "",
				'href'                 => 'javascript:void(0);',
			];
			$cta_text = $args->cta_button_text;

		}
		if($args->cta_type === 'video'){
			$cta_attrs = [
				'data-modal-toggle'    => "modalVideoPlayDefault",
				'href'                 => $args->cta_video_type === 'video_upload' ? $args->cta_video_upload : explode("?", $args->cta_vimeo_url)[0] . '?title=0&byline=0&portrait=0&api=1',
			];
			if($args->cta_video_type === 'video_upload'){
				$cta_attrs['data-background-url'] = $args->cta_preview_image;
			}
			$cta_text = $args->cta_button_text;

		}

		if(empty($cta_attrs)){
			echo '';
			return;
		}

		$cta_attrs['title'] = $cta_text;


		$result = $args->before;
		$result .= '<a '.ophir_build_atts($cta_attrs).' '.$args->cta_attr.'>';
		$cta_title = $args->title_before . $cta_text . $args->title_after;
		if($args->is_show_title){
			if($args->is_button){
				$result .= '<span>'.$cta_title.'</span>';
				$result .= '<span>'.$cta_title.'</span>';
			}else{
				$result .= $cta_title;
			}
		}

		$result .= '</a>';
		$result .= $args->after;

		echo $result;
	}
}
if (!function_exists('ophir_build_atts')) {
	function ophir_build_atts( $atts = array() ) {
		$attribute_string = '';
		foreach ( $atts as $attr => $value ) {
			if ( false !== $value && '' !== $value && is_scalar( $value ) ) {
				$value            = ( 'href' === $attr ) ? $value === 'javascript:void(0);' ? $value : esc_url( $value ) : esc_attr( $value );
				$attribute_string .= ' ' . $attr . '="' . $value . '"';
			}
		}

		return $attribute_string;
	}
}

if (!function_exists('ophir_get_dot_navigation_class')) {
	function ophir_get_dot_navigation_class($dot_navigation): string
	{
		if($dot_navigation){
			return 'section-side-nav';
		}
		return '';
	}
}

if (!function_exists('ophir_get_dot_navigation_title')) {
	function ophir_get_dot_navigation_title($section_title): string
	{
		if($section_title){
			return "section-title='$section_title'";
		}
		return '';
	}
}