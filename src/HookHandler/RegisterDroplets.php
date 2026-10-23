<?php

namespace MediaWiki\Extension\UnifiedTaskOverview\HookHandler;

use MediaWiki\Extension\ContentDroplets\Hook\ContentDropletsGetDropletsHook;
use MediaWiki\Extension\UnifiedTaskOverview\ContentDroplets\MyTasksDroplet;
use MediaWiki\Extension\UnifiedTaskOverview\TaskTypeRegistry;

/**
 * Offers a <mytasks> droplet for every registered type of task that asks for one. A
 * distribution not wanting one of them can hide it through $wgContentDropletsExcludeList.
 */
class RegisterDroplets implements ContentDropletsGetDropletsHook {

	/**
	 * @param TaskTypeRegistry $taskTypeRegistry
	 */
	public function __construct(
		private readonly TaskTypeRegistry $taskTypeRegistry
	) {
	}

	/**
	 * @inheritDoc
	 */
	public function onContentDropletsGetDroplets( array &$droplets ): void {
		foreach ( $this->taskTypeRegistry->getTypes() as $key => $type ) {
			if ( $type->droplet !== null ) {
				$droplets["mytasks-$key"] = new MyTasksDroplet( $type );
			}
		}
	}
}
