<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ttbkey   = get_option( 'wpgenie_ttbkey', '' );
$template = get_option( 'wpgenie_default_template', 'default' );
?>

<div class="wrap">
	<h1>WPGenie 기본 설정</h1>

	<form method="post" action="options.php">
		<?php
		settings_fields( 'wpgenie_settings' );
		do_settings_sections( 'wpgenie_settings' );
		?>

		<table class="form-table" role="presentation">
			<tr>
				<th scope="row">
					<label for="wpgenie_ttbkey">알라딘 OpenAPI TTBKey</label>
				</th>
				<td>
					<input
						type="text"
						id="wpgenie_ttbkey"
						name="wpgenie_ttbkey"
						value="<?php echo esc_attr( $ttbkey ); ?>"
						class="regular-text"
					/>
					<p class="description">
						알라딘 OpenAPI 사용을 위한 TTBKey를 입력하세요.
					</p>
				</td>
			</tr>

			<tr>
				<th scope="row">
					<label for="wpgenie_default_template">기본 출력 템플릿</label>
				</th>
				<td>
					<select
						id="wpgenie_default_template"
						name="wpgenie_default_template"
					>
						<option value="default" <?php selected( $template, 'default' ); ?>>
							Default Template
						</option>
					</select>
					<p class="description">
						Gutenberg 블록에서 기본으로 선택될 템플릿입니다.
					</p>
				</td>
			</tr>
		</table>

		<?php submit_button(); ?>
	</form>
</div>
