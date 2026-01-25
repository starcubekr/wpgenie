<?php
class WPGenie_DB {

	private $table;

	public function __construct() {
		global $wpdb;
		$this->table = $wpdb->prefix . 'wpgenie_books';
	}

	public function create_table() {
		global $wpdb;

		$charset_collate = $wpdb->get_charset_collate();

		$sql = "CREATE TABLE {$this->table} (
			id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
			isbn VARCHAR(20) NOT NULL,
			isbn13 VARCHAR(20),
			title TEXT,
			author TEXT,
			publisher TEXT,
			pub_date VARCHAR(20),
			price_standard INT,
			cover TEXT,
			description LONGTEXT,
			category_name TEXT,
			link TEXT,
			created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
			updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			PRIMARY KEY (id),
			UNIQUE KEY isbn (isbn)
		) $charset_collate;";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( $sql );
	}

	public function get_by_isbn( $isbn ) {
		global $wpdb;

		return $wpdb->get_row(
			$wpdb->prepare(
				"SELECT * FROM {$this->table} WHERE isbn = %s",
				$isbn
			),
			ARRAY_A
		);
	}

	public function map_item_to_row( array $item ) {
		return [
			'isbn'           => sanitize_text_field( $item['isbn'] ?? '' ),
			'isbn13'         => sanitize_text_field( $item['isbn13'] ?? '' ),
			'title'          => sanitize_text_field( $item['title'] ?? '' ),
			'author'         => sanitize_text_field( $item['author'] ?? '' ),
			'publisher'      => sanitize_text_field( $item['publisher'] ?? '' ),
			'pub_date'       => sanitize_text_field( $item['pubDate'] ?? '' ),
			'price_standard' => intval( $item['priceStandard'] ?? 0 ),
			'cover'          => esc_url_raw( $item['cover'] ?? '' ),
			'description'    => wp_kses_post( $item['description'] ?? '' ),
			'category_name'  => sanitize_text_field( $item['categoryName'] ?? '' ),
			'link'           => esc_url_raw( $item['link'] ?? '' ),
		];
	}

	public function upsert( array $row ) {
		global $wpdb;

		return $wpdb->replace(
			$this->table,
			$row
		);
	}
}
