import { useBlockProps } from '@wordpress/block-editor';

export default function save( { attributes } ) {
	const { isbn, template } = attributes;

	/**
	 * ISBN이 없으면 아무것도 저장하지 않음
	 * (render_callback에서도 동일하게 처리)
	 */
	if ( ! isbn ) {
		return null;
	}

	return (
		<div
			{ ...useBlockProps.save() }
			data-isbn={ isbn }
			data-template={ template || 'default' }
		></div>
	);
}
