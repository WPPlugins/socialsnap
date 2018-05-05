<?php
/**
 * Social Snap toggle field.
 *
 * @package    Social Snap
 * @author     Social Snap
 * @since      1.0.0
 * @license    GPL-2.0+
 * @copyright  Copyright (c) 2018, Social Snap LLC
*/
class SocialSnap_Field_editor_upload {
	
	/**
	 * Primary class constructor.
	 *
	 * @since 4.0
	 */
	function __construct( $value ) {
		$this->field 		= $value['type'];
        $this->name 		= $value['name'];
        $this->id 			= $value['id'];
        $this->default 		= isset( $value['default'] ) 	? $value['default'] 							: '';
        $this->value 		= isset( $value['value'] ) 		? $value['value'] 								: '';
        $this->description 	= isset( $value['desc'] ) 		? $value['desc'] 								: '';
        $this->dependency 	= isset( $value['dependency'] ) ? $value['dependency'] 							: '';
        $this->extradesc 	= isset( $value['extradesc'] ) 	? $value['extradesc'] 							: '';
	}

	/**
	 * HTML Output of the field
	 *
	 * @since 4.0
	 */
	public function render() {

		$class = ! $this->value ? ' hidden' : '';

		ob_start();
		?>
		<div id="<?php echo $this->id; ?>_wrapper" class="ss-field-wrapper ss-field-upload ss-upload-element ss-clearfix"<?php echo SocialSnap_Fields::dependency_builder( $this->dependency ); ?>>

			<div class="ss-left-section">
				<label for="<?php echo $this->id; ?>"><strong><?php echo $this->name; ?></strong>

					<?php if ( $this->description ) { ?>
					<span class="ss-desc"><?php echo $this->description; ?></span>
					<?php } ?>

				</label>
			</div>

			<div class="ss-right-section">
				<input id="<?php echo $this->id; ?>_img_id" type="hidden" name="<?php echo $this->id; ?>" value="<?php echo esc_attr( $this->value ); ?>">

				<a class="ss-upload-button ss-button" id="<?php echo $this->id; ?>_button" href="#" data-title="<?php esc_html_e( 'Choose or upload a file', 'socialsnap' ); ?>" data-button="<?php esc_html_e( 'Use this image', 'socialsnap' ); ?>">
					<?php esc_html_e( 'Upload Image', 'socialsnap' ); ?>	
				</a>

				<div class="wp-clearfix"></div>
				
				<div id="<?php echo $this->id; ?>-preview" class="show-upload-image">

					<?php
					
					$img_id 	= $this->value;
					$img_id 	= is_array( $img_id ) && isset( $img_id['id'] ) ? $img_id['id'] : $img_id;
					$edit_image = '#';

					// var_dump($img_id);

					if ( $img_id ) {
						$image_src  = wp_get_attachment_image_src ( $img_id, 'medium' );
						$edit_image = admin_url('post.php?post='. $img_id .'&action=edit');
						$image_full = wp_get_attachment_image_src ( $img_id, 'full' );
					?>
						<img src="<?php echo $image_src[0] ?>" alt="<?php echo $this->name; ?>"/>
					<?php } ?>

					<div class="ss-image-tools">
						
						<a href="#" class="ss-remove-image<?php echo $class; ?>" id="<?php echo $this->id; ?>_remove"><i class="ss ss-close"></i></a>

						<a href="<?php echo $edit_image; ?>" id="<?php echo $this->id; ?>_edit" target="_blank"><i class="dashicons dashicons-edit"></i></a>

						<span class="ss-image-dimension" id="<?php echo $this->id; ?>_dimension">
							<?php 
							if ( isset( $image_full[1] ) && isset( $image_full[2] ) ) {
								echo $image_full[1] . 'px x ' . $image_full[2] . 'px';
							}
							?>
						</span>

					</div>
				</div>

				<?php if ( $this->extradesc ) { ?>
					<div class="ss-extra-desc"><?php echo $this->extradesc; ?></div>
				<?php } ?>

			</div>

		</div>

		<?php
		return ob_get_clean();
	}
}