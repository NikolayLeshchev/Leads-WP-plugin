import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl } from '@wordpress/components';
import metadata from './block.json';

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
                        onChange={ ( buttonText ) => setAttributes( { buttonText } ) }
                    />
                </PanelBody>
            </InspectorControls>
            <div { ...blockProps }>
                <h3>{ attributes.title }</h3>
                <input disabled></input>
                <input disabled></input>
                <button disabled>{ attributes.buttonText }</button>
            </div>
        </>
    );
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );