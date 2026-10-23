<?php

namespace MediaWiki\Extension\UnifiedTaskOverview\ResourceLoader;

use MediaWiki\MediaWikiServices;
use MediaWiki\ResourceLoader\Context;

class TaskTypes {

	/**
	 * Package file of the <mytasks> modules with the registered types of task
	 *
	 * @param Context $context
	 * @return array
	 */
	public static function makeConfig( Context $context ): array {
		return MediaWikiServices::getInstance()->getService( 'UnifiedTaskOverview.TaskTypeRegistry' )
			->getClientConfig( $context );
	}
}
