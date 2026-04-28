<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package Ophir
 */

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function ophir_body_classes( $classes ) {
	// Adds a class of hfeed to non-singular pages.
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

	// Adds a class of no-sidebar when there is no sidebar present.
	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'no-sidebar';
	}

	return $classes;
}
add_filter( 'body_class', 'ophir_body_classes' );

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function ophir_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'ophir_pingback_header' );


function add_additional_class_on_li($classes, $item, $args) {
	if(isset($args->add_li_class)) {
		$classes = [$args->add_li_class];
	}
	if(isset($args->add_ul_class)) {
		$classes[] = $args->add_ul_class;
	}
	return $classes;
}
add_filter('nav_menu_css_class', 'add_additional_class_on_li', 1, 3);


function add_nav_menu_submenu_css_class( $classes ,$args ) {
	if(isset($args->nav_menu_submenu_css_class)) {
		$classes = [$args->nav_menu_submenu_css_class];
	}

	return $classes;
}
add_filter( 'nav_menu_submenu_css_class', 'add_nav_menu_submenu_css_class',1,2 );

add_action('admin_print_footer_scripts', function() {
	$forms = wpforms()->form->get();
	?>
	<script type="text/javascript">
        /* <![CDATA[ */
        (function($) {
            $(function() {
                $(document).on("click",'a[data-name="edit"]',function (){
                    $('#wplink-enter-flyout-form').remove()
                    $('#wp-link-flyout-form-wrapper').remove()
                    $('#wp-link-flyout-form-id-wrapper').remove()
                    $('#wp-link-video-wrapper').remove()
                    $('#wp-link-video-id-wrapper').remove()
                })
                $(document).on("click",'a[data-name="add"]',function (){
                    $('#wplink-enter-flyout-form').remove()
                    $('#wp-link-flyout-form-wrapper').remove()
                    $('#wp-link-flyout-form-id-wrapper').remove()
                    $('#wp-link-video-wrapper').remove()
                    $('#wp-link-video-id-wrapper').remove()
                })
                $(document).on("wplink-open", function(inputs_wrap) {

                    if($("#link-options").find("#wp-link-flyout-form").length == 0){
                        $("#link-options").append([
                            '<p class="howto" id="wplink-enter-flyout-form">Or Flyout Form/Video</p>',
                            "<div id='wp-link-flyout-form-wrapper'><label><span style='padding-left: 4px;'> </span><input type='checkbox' id='wp-link-flyout-form'/> Use Flyout Form</label></div>",
                            $("<div id='wp-link-flyout-form-id-wrapper'></div>").html(
                                $("<label></label>").html([
                                    $("<span style='padding-left: 4px;'>WPForm ID</span>"),
                                    $("<select style='margin-top: 5px;width: 70%;'></select>").attr({"disabled":"disabled", "id": "wp-link-flyout-form-id"}).html([
	                                    <?php foreach ($forms as $form) { ?>
                                      $("<option></option>").attr({"value":<?= $form->ID ?>}).html('<?= $form->post_title ?>'),
	                                    <?php } ?>
                                    ])
                                ])
                            ),
                            "<div id='wp-link-video-wrapper'><label><span style='padding-left: 4px;'> </span><input type='checkbox' id='wp-link-video'/> Use Video</label></div>",
                            $("<div id='wp-link-video-id-wrapper'></div>").html([
                                $("<label></label>").html([
                                    $("<span style='padding-left: 4px;'>Video Type</span>"),
                                    $("<select style='margin-top: 5px;width: 70%;'></select>").attr({"disabled":"disabled", "id": "wp-link-video-type"}).html([
                                        $("<option></option>").attr({"value":"",'disabled':'disabled','selected':'selected'}).html('---Select Video Type---'),
                                        $("<option></option>").attr({"value":"vimeo_url"}).html('Vimeo Url'),
                                        $("<option></option>").attr({"value":"video_upload"}).html('Video Upload'),
                                    ])
                                ]),
                                $("<label style='display:none;'></label>").html([
                                    $("<span style='padding-left: 4px;'>Video Upload URL</span>"),
                                    $("<input type='url' style='margin-top: 5px;width: 70%;'></input>").attr({"disabled":"disabled", "id": "wp-link-video_upload"})
                                ]),
                                $("<label style='display:none;'></label>").html([
                                    $("<span style='padding-left: 4px;'>Video Preview Image URL</span>"),
                                    $("<input type='url' style='margin-top: 5px;width: 70%;'></input>").attr({"disabled":"disabled", "id": "wp-link-video_preview_url"})
                                ]),
                                $("<label style='display:none;'></label>").html([
                                    $("<span style='padding-left: 4px;'>Vimeo URL</span>"),
                                    $("<input type='url' style='margin-top: 5px;width: 70%;'></input>").attr({"disabled":"disabled", "id": "wp-link-vimeo_url"})
                                ])
                            ])
                        ]);
                    }

                    if (wpLink && typeof(wpLink.getAttrs) == "function") {
                        wpLink.getAttrs = function() {
                            wpLink.correctURL();
							<?php /* [attention] Do not use inputs.url.val() or any input.* */ ?>
	                        let result = {
                                href: $.trim( $("#wp-link-url").val() ),
                                target: $("#wp-link-target").prop("checked") ? "_blank" : null,
	                        }
	                        if($("#wp-link-flyout-form").prop("checked")){
                                result = {
                                    href: "#",
                                    target: null,
                                    "data-button-trigger": true,
                                    "data-form-id": $("#wp-link-flyout-form-id").val(),
                                    "data-target": '#flyout-form-'+$("#wp-link-flyout-form-id").val(),
                                };
                                return result
	                        }
                            if($("#wp-link-video").prop("checked")){
                                let video_type = $("#wp-link-video-type").val()
                                let video_upload = $("#wp-link-video_upload").val()
                                let video_preview_url = $("#wp-link-video_preview_url").val()
                                let vimeo_url = $("#wp-link-vimeo_url").val()
                                if(video_type === 'vimeo_url'){
                                    result = {
                                        href: vimeo_url.split('?')[0] + "?title=0&byline=0&portrait=0&api=1",
                                        target: null,
                                        "data-modal-toggle": "modalVideoPlayDefault",
                                        "data-video-type": "vimeo_url"
                                    };
                                    return result
                                }else{
                                    result = {
                                        href: video_upload.split('?')[0],
                                        target: null,
                                        "data-modal-toggle": "modalVideoPlayDefault",
                                        "data-background-url": video_preview_url,
                                        "data-video-type": "video_upload"
                                    };
                                    return result
                                }

                            }
                            return result;
                        };

                        if(wpLink.isMCE()){
                            let linkNode = tinymce.activeEditor.$( 'a[data-wplink-edit="true"]' );
                            if ( linkNode.length ) {
                                if( typeof linkNode.attr('data-button-trigger') !== 'undefined'){
                                    $("#wp-link-flyout-form-id").val(linkNode.attr('data-form-id'))
                                    $("#wp-link-flyout-form-id").removeAttr("disabled")
                                    $("#wp-link-flyout-form").prop('checked',true)
                                }else if(typeof linkNode.attr('data-modal-toggle') !== 'undefined'){
                                    $("#wp-link-flyout-form-id").attr({"disabled":"disabled"})
                                    $("#wp-link-flyout-form").prop('checked',false)

                                    $("#wp-link-video").prop('checked',true)
                                    $("#wp-link-video-type").removeAttr("disabled").val(linkNode.attr('data-video-type'))
                                    if(linkNode.attr('data-video-type') === 'vimeo_url'){
                                        $("#wp-link-vimeo_url").removeAttr("disabled").val(linkNode.attr('href'))
                                        $("#wp-link-vimeo_url").parent().show()
                                    }else{
                                        $("#wp-link-video_upload").removeAttr("disabled").val(linkNode.attr('href'))
                                        $("#wp-link-video_upload").parent().show()
                                        $("#wp-link-video_preview_url").removeAttr("disabled").val(linkNode.attr('data-background-url'))
                                        $("#wp-link-video_preview_url").parent().show()
                                    }
                                }
                                else{
                                    $("#wp-link-flyout-form-id").attr({"disabled":"disabled"})
                                    $("#wp-link-flyout-form").prop('checked',false)
                                }
                            }
                        }
                    }
                    if (wpLink && typeof(wpLink.buildHtml) == "function") {
                        wpLink.buildHtml = function(attrs) {
                            var html = '<a href="' + attrs.href + '"';
                            if ( attrs.target ) {
                                html += ' rel="noopener" target="' + attrs.target + '"';
                            }
                            for (const attr in attrs) {
                                if(attr === 'href' || attr === 'target'){
                                    continue;
                                }
                                html += ` ${attr}="${attrs[attr]}"`;
                            }
                            return html + '>';
                        };
                    }
                    if(wpLink && typeof(wpLink.mceUpdate) == "function"){
                        wpLink.mceUpdate = function (){
                            var attrs = wpLink.getAttrs(),
                                $link, text, hasText;

                            var parser = document.createElement( 'a' );
                            parser.href = attrs.href;

                            if ( 'javascript:' === parser.protocol || 'data:' === parser.protocol ) { // jshint ignore:line
                                attrs.href = '';
                            }

                            if ( ! attrs.href ) {
                                tinymce.activeEditor.execCommand( 'unlink' );
                                wpLink.close();
                                return;
                            }

                            $link =  tinymce.activeEditor.$( 'a[data-wplink-edit="true"]' ).removeAttr( 'data-modal-toggle' )
                                .removeAttr( 'data-video-type' )
                                .removeAttr( 'data-button-trigger' )
                                .removeAttr( 'data-form-id' )
                                .removeAttr( 'data-target' )
                                .removeAttr( 'data-background-url' );

                            tinymce.activeEditor.undoManager.transact( function() {
                                if ( ! $link.length ) {
                                    tinymce.activeEditor.execCommand( 'mceInsertLink', false, { href: '_wp_link_placeholder', 'data-wp-temp-link': 1 } );
                                    $link = tinymce.activeEditor.$( 'a[data-wp-temp-link="1"]' ).removeAttr( 'data-wp-temp-link' )
                                        .removeAttr( 'data-modal-toggle' )
                                        .removeAttr( 'data-video-type' )
                                        .removeAttr( 'data-button-trigger' )
                                        .removeAttr( 'data-form-id' )
                                        .removeAttr( 'data-target' )
                                        .removeAttr( 'data-background-url' );
                                    hasText = $link.text().trim();
                                }

                                if ( ! $link.length ) {
                                    tinymce.activeEditor.execCommand( 'unlink' );
                                } else {
                                    if ( $('#wp-link-wrap').hasClass( 'has-text-field' ) ) {
                                        text = $( '#wp-link-text' ).val();

                                        if ( text ) {
                                            $link.text( text );
                                        } else if ( ! hasText ) {
                                            $link.text( attrs.href );
                                        }
                                    }

                                    attrs['data-wplink-edit'] = null;
                                    attrs['data-mce-href'] = attrs.href;
                                    $link.attr( attrs );
                                }
                            } );

                            wpLink.close( 'noReset' );
                            tinymce.activeEditor.focus();

                            if ( $link.length ) {
                                tinymce.activeEditor.selection.select( $link[0] );

                                if ( tinymce.activeEditor.plugins.wplink ) {
                                    tinymce.activeEditor.plugins.wplink.checkLink( $link[0] );
                                }
                            }

                            tinymce.activeEditor.nodeChanged();

                            // Audible confirmation message when a link has been inserted in the Editor.
                            wp.a11y.speak( wpLinkL10n.linkInserted );
                        }
                    }
                });
                $(document).on("change","#wp-link-flyout-form", function() {
                    if($(this).prop("checked")){
                        $("#wp-link-flyout-form-id").removeAttr("disabled")
                        $("#wp-link-video").prop("checked", false)

                        $("#wp-link-video-type").attr({"disabled":"disabled"})
                        $("#wp-link-vimeo_url").attr({"disabled":"disabled"})
                        $("#wp-link-video_upload").attr({"disabled":"disabled"})
                        $("#wp-link-video_preview_url").attr({"disabled":"disabled"})
                    }else{
                        $("#wp-link-flyout-form-id").attr({"disabled":"disabled"})
                    }
                })
                $(document).on("change","#wp-link-video", function() {
                    if($(this).prop("checked")){
                        $("#wp-link-video-type").removeAttr("disabled")
                        $("#wp-link-vimeo_url").removeAttr("disabled")
                        $("#wp-link-video_upload").removeAttr("disabled")
                        $("#wp-link-video_preview_url").removeAttr("disabled")

                        $("#wp-link-flyout-form").prop("checked",false)
                        $("#wp-link-flyout-form-id").attr({"disabled":"disabled"})
                    }else{
                        $("#wp-link-video-type").attr({"disabled":"disabled"})
                        $("#wp-link-vimeo_url").attr({"disabled":"disabled"})
                        $("#wp-link-video_upload").attr({"disabled":"disabled"})
                        $("#wp-link-video_preview_url").attr({"disabled":"disabled"})
                    }
                })
                $(document).on("change","#wp-link-video-type", function() {
                    if($(this).val() === 'vimeo_url'){
                        $("#wp-link-vimeo_url").removeAttr("disabled").parent().show()
                        $("#wp-link-video_upload").attr({"disabled":"disabled"}).parent().hide()
                        $("#wp-link-video_preview_url").attr({"disabled":"disabled"}).parent().hide()
                    }else{
                        $("#wp-link-vimeo_url").attr({"disabled":"disabled"}).parent().hide()
                        $("#wp-link-video_upload").removeAttr("disabled").parent().show()
                        $("#wp-link-video_preview_url").removeAttr("disabled").parent().show()
                    }
                })
            });
        })(jQuery);
        /* ]]> */
	</script>
	<?php
}, 45);