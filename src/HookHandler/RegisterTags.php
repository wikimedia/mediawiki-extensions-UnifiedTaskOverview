<?php

namespace MediaWiki\Extension\UnifiedTaskOverview\HookHandler;

use MediaWiki\Extension\UnifiedTaskOverview\Tag\MyTasks;
use MediaWiki\Extension\UnifiedTaskOverview\TaskTypeRegistry;
use MWStake\MediaWiki\Component\GenericTagHandler\Hook\MWStakeGenericTagHandlerInitTagsHook;

class RegisterTags implements MWStakeGenericTagHandlerInitTagsHook {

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
	public function onMWStakeGenericTagHandlerInitTags( array &$tags ) {
		$tags[] = new MyTasks( $this->taskTypeRegistry );
	}
}
