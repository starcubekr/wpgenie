<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WPGenie_REST {

	public static function register_routes() {

		register_rest_route(
			'wpgenie/v1',
			'/book',
			[
				'methods'  => 'POST',
				'callback' => [ self::class, 'handle_request' ],
				'permission_callback' => function () {
					return current_user_can( 'edit_posts' );
				},
			]
		);
	}

	public static function handle_request( WP_REST_Request $request ) {

		$isbn = sanitize_text_field( $request->get_param( 'isbn' ) );

		if ( empty( $isbn ) ) {
			return new WP_REST_Response(
				[ 'status' => 'invalid_isbn' ],
				400
			);
		}

		$db = new WPGenie_DB();

		// 1. DB 우선 조회
		$book = $db->get_by_isbn( $isbn );
		if ( $book ) {
			return [
				'status' => 'success',
				'data'   => $book,
			];
		}

		// 2. API 호출
		$ttbkey = get_option( 'wpgenie_ttbkey' );
		if ( empty( $ttbkey ) ) {
			return [
				'status' => 'auth_error',
				'message' => 'TTBKey not set',
			];
		}

		$response = WPGenie_API::fetch_by_isbn( $ttbkey, $isbn );

		if ( isset( $response['errorCode'] ) ) {

			if ( (int) $response['errorCode'] === 4 ) {
				return [ 'status' => 'auth_error' ];
			}

			if ( (int) $response['errorCode'] === 999 ) {
				return [ 'status' => 'quota_error' ];
			}

			return [ 'status' => 'api_error' ];
		}

		if ( empty( $response['item'][0] ) ) {
			return [ 'status' => 'api_error' ];
		}

		$item = $response['item'][0];
		$row  = $db->map_item_to_row( $item );

		$db->upsert( $row );

		return [
			'status' => 'success',
			'data'   => $row,
		];
	}
}
