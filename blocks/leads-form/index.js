import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl } from '@wordpress/components';
import metadata from './block.json';
import './style.css';
import './editor.css';

// Edit
function Edit( { attributes, setAttributes } ) {
	const blockProps = useBlockProps();

	return (
		<>
			<InspectorControls>
				<PanelBody title="Настройки формы">
					<TextControl
						label="Заголовок"
						value={ attributes.title }
						onChange={ ( title ) => setAttributes( { title } ) }
					/>
					<TextControl
						label="Текст кнопки"
						value={ attributes.buttonText }
						onChange={ ( buttonText ) =>
							setAttributes( { buttonText } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<h3>{ attributes.title }</h3>
				<form
					className="leads-form"
					onSubmit={ ( event ) => event.preventDefault() }
				>
					<input
						className="name"
						type="text"
						placeholder="Ваше имя"
						disabled
					/>
					<input
						className="email"
						type="email"
						placeholder="Ваш email"
						disabled
					/>
					<button className="submit" type="button" disabled>
						{ attributes.buttonText }
					</button>
				</form>
				<p className="leads-form__message" role="status"></p>
			</div>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
