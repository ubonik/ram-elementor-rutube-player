<?php
/**
 * Plugin Name: Ram Elementor RuTube Player
 * Description: Embed RuTube videos in Elementor (OOP version)
 * Version: 1.0
 * Author: Ram
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ram_Elementor_RuTube_Player_Plugin {

	protected static $instance = null;

	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		$this->setup_hooks();
	}

	private function setup_hooks() {
		// Только после полной загрузки всех плагинов
		add_action( 'plugins_loaded', [ $this, 'on_plugins_loaded' ] );
	}

	public function on_plugins_loaded() {
		// Проверяем, что Elementor активен и загружен
		if ( ! class_exists( '\Elementor\Plugin' ) ) {
			return;
		}

		// Регистрируем виджет через Elementor-хук
		add_action( 'elementor/widgets/register', [ $this, 'register_rutube_widget' ] );
	}

	public function register_rutube_widget( $widgets_manager ) {
		require_once __DIR__ . '/widgets/class-ram-elementor-rutube-widget.php';
		$widgets_manager->register( new \Ram_Elementor_RuTube_Widget() );
	}
}

// Запускаем плагин
Ram_Elementor_RuTube_Player_Plugin::get_instance();