import { registerBlockType } from '@wordpress/blocks';
import { ServerSideRender } from '@wordpress/server-side-render';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, RangeControl, ToggleControl  } from '@wordpress/components';
import metadata from './block.json';

// Edit
function Edit( { attributes, setAttributes } ) {
	const blockProps = useBlockProps();

	return (
		<>
			<InspectorControls>
				<PanelBody title="Настройки отображения заявок">
					<RangeControl
						label='Количество отображаемых лидов'
						value={ attributes.count }
						onChange={ ( count ) => setAttributes( { count } ) }
						min={ 1 }
						max={ 20 }
					/>
					<ToggleControl
						label="Отображать статус"
						checked={ attributes.showStatus }
						onChange={ ( showStatus ) => setAttributes( { showStatus } ) }
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
                <ServerSideRender attributes={ attributes } block={ metadata.name } />
			</div>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
