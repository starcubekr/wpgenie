import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import {
	PanelBody,
	TextControl,
	SelectControl,
	Notice,
	Spinner,
} from '@wordpress/components';
import { useEffect, useState } from '@wordpress/element';
import apiFetch from '@wordpress/api-fetch';

export default function Edit( { attributes, setAttributes } ) {
	const { isbn, template, status, errorMessage } = attributes;

	const [ ttbKey, setTtbKey ] = useState( '' );
	const [ isReady, setIsReady ] = useState( false );

	/**
	 * 초기 로드: 관리자 설정 값 가져오기
	 */
	useEffect( () => {
		apiFetch( { path: '/wp/v2/settings' } ).then( ( settings ) => {
			const key = settings.wpgenie_ttbkey || '';
			const defaultTemplate =
				settings.wpgenie_default_template || 'default';

			setTtbKey( key );

			if ( ! template ) {
				setAttributes( { template: defaultTemplate } );
			}

			setIsReady( true );
		} );
	}, [] );	

	/**
	 * ISBN 형식 검증 (간단 버전)
	 */
	const isValidISBN = ( value ) => {
		const cleaned = value.replace( /[^0-9X]/gi, '' );
		return cleaned.length === 10 || cleaned.length === 13;
	};

	/**
	 * ISBN 입력 처리
	 */
	const onChangeISBN = async ( value ) => {
		setAttributes( {
			isbn: value,
			status: 'idle',
			errorMessage: '',
		} );

		if ( ! isValidISBN( value ) ) {
			setAttributes( {
				status: 'api_error',
				errorMessage: __( 'ISBN 형식이 올바르지 않습니다.', 'wpgenie' ),
			} );
			return;
		}

		if ( ! ttbKey ) {
			setAttributes( {
				status: 'auth_error',
				errorMessage: __( 'TTBKey가 설정되지 않았습니다.', 'wpgenie' ),
			} );
			return;
		}

		setAttributes( { status: 'loading' } );

		try {
			const response = await apiFetch( {
				path: '/wpgenie/v1/book',
				method: 'POST',
				data: { isbn: value },
			} );

			if ( response.status !== 'success' ) {
				setAttributes( {
					status: response.status || 'api_error',
					errorMessage:
						response.message ||	__( 'API 오류가 발생했습니다.', 'wpgenie' ),
				} );
				return;
			}

			setAttributes( {
				status: 'success',
				errorMessage: '',
			} );
		} catch ( e ) {
			setAttributes( {
				status: 'api_error',
				errorMessage: e.message,
			} );
		}
	};
	/**
	 * 상태별 미리보기 렌더링
	 */
	const renderPreview = () => {
		switch ( status ) {
			case 'loading':
				return <Spinner />;
			case 'success':
				return (
					<p>
						{ __(
							'도서 정보가 정상적으로 불러와졌습니다.',
							'wpgenie'
						) }
					</p>
				);
			case 'auth_error':
			case 'quota_error':
			case 'api_error':
				return (
					<Notice status="error" isDismissible={ false }>
						{ errorMessage }
					</Notice>
				);
			default:
				return (
					<p>{ __('ISBN을 입력하면 도서 정보가 표시됩니다.', 'wpgenie'	) }</p>
				);
		}
	};

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( '도서 설정', 'wpgenie' ) }>
					{ !ttbKey && (
						<Notice status="warning" isDismissible={ false }>
							<p>
								{ __('TTBKey가 설정되지 않았습니다.','wpgenie') }								
							</p>
							<p>
								<a href="/wp-admin/admin.php?page=wpgenie">
									{ __( '설정 페이지로 이동', 'wpgenie' ) }
								</a>
							</p>							
						</Notice>
					) }
					<TextControl
						label={ __( 'ISBN', 'wpgenie' ) }
						value={ isbn }
						disabled={ ! ttbKey }
						help={ __(
							'ISBN-10 또는 ISBN-13을 입력하세요.',
							'wpgenie'
						) }
						onChange={ onChangeISBN }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>

					<SelectControl
						label={ __( '출력 템플릿', 'wpgenie' ) }
						value={ template }
						options={ [
							{
								label: 'Default',
								value: 'default',
							},					
						] }
						onChange={ ( value ) =>	setAttributes( { template: value } )	}
						__next40pxDefaultSize	
						__nextHasNoMarginBottom
					/>
				</PanelBody>
			</InspectorControls>

			<div { ...useBlockProps() }>
				{ ! isReady ? <Spinner /> : renderPreview() }
			</div>
		</>
	);
}
