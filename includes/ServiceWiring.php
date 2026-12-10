<?php

use MediaWiki\Extension\UnifiedTaskOverview\TaskStore;
use MediaWiki\Extension\UnifiedTaskOverview\TaskTypeRegistry;
use MediaWiki\Logger\LoggerFactory;
use MediaWiki\MediaWikiServices;
use MediaWiki\Registration\ExtensionRegistry;

return [
	'UnifiedTaskOverview.TaskStore' => static function ( MediaWikiServices $services ): TaskStore {
		return new TaskStore(
			$services->getConnectionProvider(),
			LoggerFactory::getInstance( 'UnifiedTaskOverview' ),
			$services->getActorNormalization()
		);
	},
	'UnifiedTaskOverview.TaskTypeRegistry' => static function ( MediaWikiServices $services ): TaskTypeRegistry {
		return new TaskTypeRegistry(
			ExtensionRegistry::getInstance()->getAttribute( 'UnifiedTaskOverviewTaskTypeRegistry' ),
			LoggerFactory::getInstance( 'UnifiedTaskOverview' )
		);
	},
];
