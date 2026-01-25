<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WPGenie_API {

	const API_ENDPOINT = 'https://www.aladin.co.kr/ttb/api/ItemLookUp.aspx';

	public static function fetch_by_isbn( $ttbkey, $isbn ) {

		$args = [
			'ttbkey'     => $ttbkey,
			'itemIdType' => 'ISBN',
			'ItemId'     => $isbn,
			'output'     => 'js',
			'Version'    => '20131101',
		];

		$url = add_query_arg( $args, self::API_ENDPOINT );

		$response = wp_remote_get( $url, [
			'timeout' => 10,
		] );

		if ( is_wp_error( $response ) ) {
			return [
				'error' => true,
				'message' => $response->get_error_message(),
			];
		}

		$body = wp_remote_retrieve_body( $response );
		$data = json_decode( $body, true );

		if ( ! is_array( $data ) ) {
			return [
				'error' => true,
				'message' => 'Invalid API response',
			];
		}

		return $data;
	}
}
