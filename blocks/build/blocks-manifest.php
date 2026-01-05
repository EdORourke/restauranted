<?php
// This file is generated. Do not modify it manually.
return array(
	'phonelink' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'restauranted/phonelink',
		'version' => '0.1.0',
		'title' => 'Phonelink',
		'category' => 'widgets',
		'icon' => 'smiley',
		'description' => 'Create a simple, click-to-dial phone number link.',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false,
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true
			),
			'spacing' => array(
				'padding' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'fontFamily' => true
			),
			'background' => array(
				'backgroundImage' => true
			)
		),
		'attributes' => array(
			'showPhoneInput' => array(
				'type' => 'boolean',
				'default' => true
			),
			'enteredNumber' => array(
				'type' => 'string'
			),
			'displayNumber' => array(
				'type' => 'string',
				'default' => ''
			),
			'showMobileIcon' => array(
				'type' => 'boolean',
				'default' => false
			),
			'mobileWidth' => array(
				'type' => 'number',
				'default' => 768
			),
			'style' => array(
				'type' => 'object',
				'default' => array(
					'color' => array(
						'background' => '',
						'text' => '#fbe9d0'
					),
					'spacing' => array(
						'padding' => array(
							'top' => '3px',
							'right' => '12px',
							'bottom' => '3px',
							'left' => '12px'
						)
					),
					'typography' => array(
						'fontSize' => '18px'
					)
				)
			)
		),
		'textdomain' => 'phonelink',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'rd-hero' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'restauranted/rd-hero',
		'version' => '0.1.0',
		'title' => 'Rd Hero',
		'category' => 'widgets',
		'description' => 'Hero block for Restauranted Theme.',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false,
			'color' => array(
				'text' => true,
				'background' => false
			),
			'typography' => array(
				'text' => true,
				'__experimentalFontFamily' => true
			)
		),
		'attributes' => array(
			'bkgdImg' => array(
				'type' => 'string',
				'default' => 'xxx'
			),
			'showTitle' => array(
				'type' => 'boolean',
				'default' => true
			),
			'titleText' => array(
				'type' => 'string',
				'default' => 'Restauranted'
			),
			'titleSize' => array(
				'type' => 'number',
				'default' => 5
			),
			'titleShadow' => array(
				'type' => 'boolean',
				'default' => true
			),
			'showOverlay' => array(
				'type' => 'boolean',
				'default' => true
			),
			'overlayOrientation' => array(
				'type' => 'string',
				'default' => 'otop'
			),
			'overlayOpacity' => array(
				'type' => 'number',
				'default' => 79
			),
			'titleBkgdHeight' => array(
				'type' => 'number'
			),
			'titlePosY' => array(
				'type' => 'number',
				'default' => 5
			),
			'imageId' => array(
				'type' => 'number'
			),
			'bkgdPosY' => array(
				'type' => 'number',
				'default' => 0
			),
			'bkgdPosX' => array(
				'type' => 'string'
			)
		),
		'textdomain' => 'rd-hero',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'rd-image-gallery' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'restauranted/rd-image-gallery',
		'version' => '0.1.0',
		'title' => 'Rd Image Gallery',
		'category' => 'widgets',
		'description' => 'Image gallery for Restauranted Theme.',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false
		),
		'attributes' => array(
			'blockWidth' => array(
				'type' => 'number'
			)
		),
		'textdomain' => 'restauranted',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'rd-image-gallery-image' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'restauranted/rd-image-gallery-image',
		'version' => '0.1.0',
		'title' => 'Rd Image Gallery',
		'category' => 'widgets',
		'description' => 'Image gallery image for Restauranted Theme.',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false
		),
		'attributes' => array(
			'imageId' => array(
				'type' => 'number'
			),
			'imageWidth' => array(
				'type' => 'number'
			),
			'imageHeight' => array(
				'type' => 'number'
			)
		),
		'textdomain' => 'restauranted',
		'parent' => array(
			'restauranted/rd-image-gallery'
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'rd-menu' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'restauranted/rd-menu',
		'version' => '0.1.0',
		'title' => 'RD Menu',
		'category' => 'widgets',
		'description' => 'An RD Menu block',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false
		),
		'attributes' => array(
			'hasBorder' => array(
				'type' => 'boolean',
				'default' => false
			),
			'borderOpacity' => array(
				'type' => 'number',
				'default' => 99
			),
			'borderColor' => array(
				'type' => 'string',
				'default' => '#244855'
			),
			'borderRGBA' => array(
				'type' => 'string',
				'default' => 'rgba(36,72,85,0.99)'
			),
			'borderWidth' => array(
				'type' => 'number',
				'default' => 1
			),
			'hasBoxShadow' => array(
				'type' => 'boolean',
				'default' => false
			)
		),
		'textdomain' => 'restauranted',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'rd-menu-column' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'restauranted/rd-menu-column',
		'version' => '0.1.0',
		'title' => 'RD Menu Column',
		'category' => 'design',
		'description' => 'An RD Menu column',
		'example' => array(
			
		),
		'supports' => array(
			'align' => array(
				'wide',
				'full'
			),
			'anchor' => true,
			'html' => false,
			'color' => array(
				'gradients' => true,
				'link' => true,
				'__experimentalDefaultControls' => array(
					'background' => true,
					'text' => true
				)
			),
			'spacing' => array(
				'padding' => true,
				'__experimentalDefaultControls' => array(
					'padding' => false
				)
			)
		),
		'attributes' => array(
			'verticalAlignment' => array(
				'type' => 'string'
			),
			'width' => array(
				'type' => 'string'
			)
		),
		'usesContext' => array(
			'restauranted/rd-menu-columns/verticalAlignment'
		),
		'textdomain' => 'restauranted',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'parent' => array(
			'restauranted/rd-menu-columns'
		)
	),
	'rd-menu-columns' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'restauranted/rd-menu-columns',
		'version' => '0.1.0',
		'title' => 'RD Menu Columns',
		'category' => 'design',
		'description' => 'An RD Menu column',
		'example' => array(
			
		),
		'supports' => array(
			'align' => array(
				'wide',
				'full'
			),
			'anchor' => true,
			'html' => false,
			'color' => array(
				'gradients' => true,
				'link' => true,
				'__experimentalDefaultControls' => array(
					'background' => true,
					'text' => true
				)
			),
			'spacing' => array(
				'blockGap' => true,
				'margin' => array(
					'top',
					'bottom'
				),
				'padding' => true,
				'__experimentalDefaultControls' => array(
					'padding' => false,
					'blockGap' => false
				)
			),
			'__experimentalLayout' => array(
				'allowSwitching' => false,
				'allowInheriting' => false,
				'default' => array(
					'type' => 'flex',
					'flexWrap' => 'nowrap'
				)
			)
		),
		'attributes' => array(
			'verticalAlignment' => array(
				'type' => 'string'
			),
			'isStackedOnMobile' => array(
				'type' => 'boolean',
				'default' => true
			)
		),
		'providesContext' => array(
			'restauranted/rd-menu-column/verticalAlignment' => 'verticalAlignment'
		),
		'textdomain' => 'restauranted',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'parent' => array(
			'restauranted/rd-menu'
		)
	),
	'rd-menu-heading' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'restauranted/rd-menu-heading',
		'version' => '0.1.0',
		'title' => 'RD Menu Heading',
		'category' => 'widgets',
		'description' => 'An heading to be included in the RD Menu block',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false,
			'color' => array(
				'text' => true,
				'background' => false
			),
			'typography' => array(
				'text' => true,
				'__experimentalFontFamily' => true,
				'fontSize' => true,
				'textAlign' => true
			)
		),
		'attributes' => array(
			'titleText' => array(
				'type' => 'string'
			),
			'titlePaddingTop' => array(
				'type' => 'number',
				'default' => 0
			),
			'titlePaddingBot' => array(
				'type' => 'number',
				'default' => 0
			),
			'hasDivider' => array(
				'type' => 'boolean',
				'default' => false
			),
			'dividerPosY' => array(
				'type' => 'number',
				'default' => 0
			),
			'dividerWidth' => array(
				'type' => 'number',
				'default' => 100
			),
			'dividerStyle' => array(
				'type' => 'string',
				'default' => 'hr-normal'
			)
		),
		'textdomain' => 'restauranted',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js',
		'parent' => array(
			'restauranted/rd-menu'
		)
	),
	'rd-menu-item' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'restauranted/rd-menu-item',
		'version' => '0.1.0',
		'title' => 'RD Menu Item',
		'category' => 'widgets',
		'description' => 'An item to be included in the RD Menu block',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false,
			'color' => array(
				'text' => true,
				'background' => false
			),
			'typography' => array(
				'text' => true,
				'__experimentalFontFamily' => true
			)
		),
		'attributes' => array(
			'itemTitle' => array(
				'type' => 'string'
			),
			'itemDesc' => array(
				'type' => 'string',
				'default' => ''
			),
			'itemPrice' => array(
				'type' => 'string'
			)
		),
		'textdomain' => 'restauranted',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js',
		'parent' => array(
			'restauranted/rd-menu'
		)
	),
	'rd-menu-notes' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'restauranted/rd-menu-notes',
		'version' => '0.1.0',
		'title' => 'RD Menu Notes',
		'category' => 'widgets',
		'description' => 'Notes for RD Menu',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false,
			'color' => array(
				'text' => true
			),
			'typography' => array(
				'__experimentalFontFamily' => true,
				'fontSize' => true,
				'textAlign' => true
			),
			'__experimentalBorder' => array(
				'color' => true,
				'radius' => true,
				'style' => true,
				'width' => true
			)
		),
		'attributes' => array(
			'noteText' => array(
				'type' => 'string',
				'default' => ''
			),
			'paddingTop' => array(
				'type' => 'number',
				'default' => 0
			),
			'paddingBottom' => array(
				'type' => 'number',
				'default' => 0
			)
		),
		'textdomain' => 'restauranted',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js',
		'parent' => array(
			'restauranted/rd-menu'
		)
	),
	'rd-menu-title' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'restauranted/rd-menu-title',
		'version' => '0.1.0',
		'title' => 'RD Menu Main Title',
		'category' => 'widgets',
		'description' => 'Main Title for RD Menu',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false,
			'color' => array(
				'text' => true
			),
			'typography' => array(
				'__experimentalFontFamily' => true,
				'fontSize' => true,
				'textAlign' => true
			)
		),
		'attributes' => array(
			'titleText' => array(
				'type' => 'string'
			),
			'paddingTop' => array(
				'type' => 'number',
				'default' => 0
			),
			'paddingBottom' => array(
				'type' => 'number',
				'default' => 0
			),
			'hasDivider' => array(
				'type' => 'boolean',
				'default' => false
			),
			'dividerPosY' => array(
				'type' => 'number',
				'default' => -10
			),
			'dividerWidth' => array(
				'type' => 'number',
				'default' => 100
			),
			'dividerType' => array(
				'type' => 'string',
				'default' => 'hr-symbol'
			),
			'dividerOpacity' => array(
				'type' => 'number',
				'default' => 99
			)
		),
		'textdomain' => 'restauranted',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js',
		'parent' => array(
			'restauranted/rd-menu'
		)
	)
);
