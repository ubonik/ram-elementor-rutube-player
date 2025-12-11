<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ram_Elementor_RuTube_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'ram_rutube_player';
	}

	public function get_title() {
		return __( 'RuTube Player (Ram)', 'ram_rutube' );
	}

	public function get_icon() {
		return 'eicon-video-playlist';
	}

	public function get_categories() {
		return [ 'general' ];
	}

	protected function register_controls() {
		$this->start_controls_section(
			'content_section',
			[
				'label' => __( 'RuTube Video', 'ram_rutube' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'video_id',
			[
				'label'       => __( 'RuTube Video ID', 'ram_rutube' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'placeholder' => '053b78810901413f4bd17f332776d7c1',
				'description' => __( 'Enter the video ID from the RuTube URL', 'ram_rutube' ),
			]
		);

		$this->add_control(
			'custom_thumbnail',
			[
				'label' => __( 'Custom Thumbnail', 'ram_rutube' ),
				'type'  => \Elementor\Controls_Manager::MEDIA,
				'default' => [],
				'description' => __( 'If not set, auto thumbnail from RuTube will be used.', 'ram_rutube' ),
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Image_Size::get_type(),
			[
				'name' => 'thumbnail_size',
				'default' => 'large',
			]
		);

		$this->add_control(
			'width',
			[
				'label' => __( 'Width (px)', 'ram_rutube' ),
				'type'  => \Elementor\Controls_Manager::NUMBER,
				'default' => 720,
				'min'   => 320,
				'max'   => 1920,
				'step'  => 10,
			]
		);

		$this->add_control(
			'height',
			[
				'label' => __( 'Height (px)', 'ram_rutube' ),
				'type'  => \Elementor\Controls_Manager::NUMBER,
				'default' => 405,
				'min'   => 180,
				'max'   => 1080,
				'step'  => 5,
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$video_id = sanitize_text_field( $settings['video_id'] );

		if ( ! $video_id ) {
			echo '<div style="padding:15px;background:#ffebee;color:#c62828;border:1px solid #ef9a9a;">' .
			     esc_html__( 'Please enter a RuTube video ID.', 'ram_rutube' ) .
			     '</div>';
			return;
		}

		$width  = (int) $settings['width'];
		$height = (int) $settings['height'];

		// === Определяем URL превью ===
		$thumbnail_url = '';

		if ( ! empty( $settings['custom_thumbnail']['id'] ) ) {
			// Кастомное изображение через Elementor
			$thumbnail_url = \Elementor\Group_Control_Image_Size::get_attachment_image_src(
				$settings['custom_thumbnail']['id'],
				'thumbnail_size',
				$settings
			);
		}

		if ( ! $thumbnail_url ) {
			// Auto thumbnail от Rutube
			$thumbnail_url = 'https://rutube.ru/api/video/' . $video_id . '/thumbnail/?redirect=1';
		}

		// Уникальный ID для контейнера (для JS)
		$placeholder_id = 'ram_rutube_placeholder_' . uniqid();

		?>
		<div class="ram_elementor_rutube_player" style="width: <?php echo $width; ?>px; max-width: 100%;">
			<div id="<?php echo esc_attr( $placeholder_id ); ?>" class="ram_rutube_placeholder" style="position: relative; cursor: pointer;">
				<img
					src="<?php echo esc_url( $thumbnail_url ); ?>"
					alt="<?php esc_attr_e( 'RuTube video preview', 'ram_rutube' ); ?>"
					style="width: 100%; height: auto;"
					width="<?php echo (int) $width; ?>"
					height="<?php echo (int) $height; ?>"
				/>
				<div class="ram_rutube_play_button" style="
					position: absolute;
					top: 50%;
					left: 50%;
					transform: translate(-50%, -50%);
					width: 60px;
					height: 60px;
					background: rgba(0,0,0,0.7);
					border-radius: 50%;
					display: flex;
					align-items: center;
					justify-content: center;
				">
					<svg width="24" height="24" viewBox="0 0 24 24" style="fill: white;">
						<path d="M8 5v14l11-7z"/>
					</svg>
				</div>
			</div>
		</div>

		<script>
		( function() {
			const placeholder = document.getElementById('<?php echo esc_js( $placeholder_id ); ?>');
			if ( ! placeholder ) return;

			placeholder.addEventListener('click', function() {
				const iframe = document.createElement('iframe');
				iframe.width = <?php echo (int) $width; ?>;
				iframe.height = <?php echo (int) $height; ?>;
				iframe.src = 'https://rutube.ru/play/embed/<?php echo esc_js( $video_id ); ?>/?autoplay=1';
				iframe.frameBorder = '0';
				iframe.allow = 'clipboard-write; autoplay; fullscreen';
				iframe.allowFullscreen = true;

				this.replaceWith(iframe);
			});
		} )();
		</script>
		<?php
	}
}