<?php

namespace MediaWiki\Extension\UnifiedTaskOverview\HookHandler\LoadExtensionSchemaUpdates;

use MediaWiki\Installer\DatabaseUpdater;
use MediaWiki\Installer\Hook\LoadExtensionSchemaUpdatesHook;
use PopulateUtoTasksActor;

class RunDatabaseUpdates implements LoadExtensionSchemaUpdatesHook {

	/**
	 * @param DatabaseUpdater $updater
	 *
	 * @return bool|void
	 */
	public function onLoadExtensionSchemaUpdates( $updater ) {
		$dbType = $updater->getDB()->getType();
		$dir = dirname( __DIR__, 3 );

		$updater->addExtensionTable(
			'uto_tasks',
			"$dir/db/$dbType/uto_tasks.sql"
		);
		$updater->addExtensionField(
			'uto_tasks',
			'uto_actor_id',
			"$dir/db/$dbType/uto_tasks_actor_patch.sql"
		);
		$updater->addPostDatabaseUpdateMaintenance( PopulateUtoTasksActor::class );
	}
}
