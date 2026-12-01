import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps, RichText } from '@wordpress/block-editor';
import metadata from './block.json';

// Edit 
function Edit( { attributes, setAttributes } ) {
	const blockProps = useBlockProps();

    return (
        <RichText { ...blockProps } tagName="p"
	          value={ attributes.content }
	          onChange={ ( content ) => setAttributes( { content } ) }
	          placeholder="Напиши заметку…" />
    );
}

// Save
function Save( { attributes } ) {
	const blockProps = useBlockProps.save();

	return (
        <RichText.Content { ...blockProps } tagName="p" value={ attributes.content } />
    );
}

registerBlockType( metadata.name, { edit: Edit, save: Save } );