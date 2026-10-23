window.ext = window.ext || {};
ext.unifiedTaskOverview = ext.unifiedTaskOverview || {};
ext.unifiedTaskOverview.ve = ext.unifiedTaskOverview.ve || {};

/**
 * Registered types of task, see TaskTypeRegistry
 *
 * @type {Object}
 */
const TYPES = require( './types.json' );

/**
 * Every droplet opens the inspector of the tag with its own type preset, so a list
 * inserted through the droplet of a type starts out showing that type.
 */
Object.keys( TYPES ).filter( ( type ) => TYPES[ type ].hasDroplet ).forEach( ( type ) => {
	ve.ui.commandRegistry.register(
		new ve.ui.Command(
			'mytasks-' + type + 'Command', 'window', 'open',
			{
				args: [
					'mytasksInspector',
					{ commandParams: { types: type } }
				]
			}
		)
	);
} );

/**
 * Defines ext.unifiedTaskOverview.ve.MyTasksDefinition. Only called once VisualEditorPlus
 * asks for the definition of the tag, so its base class is loaded without this module
 * depending on VisualEditorPlus, which UnifiedTaskOverview does not require.
 */
function defineMyTasksDefinition() {
	if ( ext.unifiedTaskOverview.ve.MyTasksDefinition ) {
		return;
	}

	/**
	 * Custom VisualEditor tag definition for the <mytasks> tag.
	 *
	 * @param {Object} spec
	 */
	ext.unifiedTaskOverview.ve.MyTasksDefinition = function ( spec ) {
		ext.unifiedTaskOverview.ve.MyTasksDefinition.super.call( this, spec );
	};

	OO.inheritClass(
		ext.unifiedTaskOverview.ve.MyTasksDefinition,
		ext.visualEditorPlus.ui.tag.Definition
	);

	/**
	 * A tag that names no types yet is preset with the type of the droplet it is inserted
	 * with. Tags from before the list could show several types name a single "type", which
	 * is taken over into "types" and dropped from the tag on saving.
	 *
	 * @param {Object} data
	 * @param {ve.ui.Inspector} inspector
	 * @return {Object}
	 */
	ext.unifiedTaskOverview.ve.MyTasksDefinition.prototype.modifyDataBeforeSetToInspector =
		function ( data, inspector ) {
			data = Object.assign( {}, data || {} );
			if ( !data.types && data.type ) {
				data.types = data.type;
			}
			delete data.type;
			if ( !data.types && inspector.commandParams.types ) {
				data.types = inspector.commandParams.types;
			}
			// Would otherwise be split into [ "" ] and rendered as an empty chip
			if ( data.types === '' ) {
				delete data.types;
			}
			return data;
		};

	/**
	 * Puts the preset of the droplet into the tag right away, so the new tag shows it
	 * even before the editor changes anything in the inspector.
	 *
	 * @param {ve.ui.Inspector} inspector
	 * @param {Object} attrs
	 */
	ext.unifiedTaskOverview.ve.MyTasksDefinition.prototype.setValues =
		function ( inspector, attrs ) {
			ext.unifiedTaskOverview.ve.MyTasksDefinition.super.prototype.setValues.call(
				this, inspector, attrs
			);
			attrs = attrs || {};
			if ( inspector.inspectorForm && inspector.commandParams.types &&
				!attrs.types && !attrs.type
			) {
				inspector.onChangeHandler();
			}
		};

	/**
	 * The inspector is reused for every tag, so the preset of a droplet must not carry
	 * over to the next tag it is opened for.
	 *
	 * @param {Object} data
	 * @param {ve.ui.Inspector} inspector
	 */
	ext.unifiedTaskOverview.ve.MyTasksDefinition.prototype.onTeardown =
		function ( data, inspector ) {
			ext.unifiedTaskOverview.ve.MyTasksDefinition.super.prototype.onTeardown.call(
				this, data, inspector
			);
			inspector.commandParams = {};
		};

	/**
	 * Render the help popups of the form fields into the overlay, like the dropdown menus.
	 *
	 * @param {ve.ui.Inspector} inspector
	 * @return {jQuery.Promise}
	 */
	ext.unifiedTaskOverview.ve.MyTasksDefinition.prototype.createForm = function ( inspector ) {
		// Capture phase, so the popup is moved before its help button opens it
		[ 'mousedown', 'keydown' ].forEach( ( type ) => {
			inspector.$content[ 0 ].addEventListener( type, ( e ) => {
				const $popup = $( e.target ).closest( '.oo-ui-fieldLayout-help' )
					.children( '.oo-ui-popupWidget' );
				if ( $popup.length ) {
					OO.ui.getDefaultOverlay().append( $popup );
				}
			}, true );
		} );
		return ext.unifiedTaskOverview.ve.MyTasksDefinition.super.prototype.createForm
			.call( this, inspector );
	};
}

mw.hook( 'ext.visualEditorPlus.tags.getTagDefinition' ).add( ( definitionData, tagDefinition ) => {
	if ( definitionData.tagname === 'mytasks' ) {
		defineMyTasksDefinition();
		tagDefinition.instance = new ext.unifiedTaskOverview.ve.MyTasksDefinition( definitionData );
	}
} );
