<?php

namespace MediaWiki\Extension\UnifiedTaskOverview\Tag\Handler;

use MediaWiki\Extension\UnifiedTaskOverview\TaskTypeRegistry;
use MediaWiki\Html\Html;
use MediaWiki\Parser\Parser;
use MediaWiki\Parser\PPFrame;
use MWStake\MediaWiki\Component\GenericTagHandler\ITagHandler;

class MyTasksHandler implements ITagHandler {

	/**
	 * @param TaskTypeRegistry $taskTypeRegistry
	 */
	public function __construct(
		private readonly TaskTypeRegistry $taskTypeRegistry
	) {
	}

	/**
	 * The list itself is built on the client, from the tasks of the current user, so
	 * only the container is rendered here - with the types of task it is to show. No
	 * types means all of them.
	 *
	 * @inheritDoc
	 */
	public function getRenderedContent( string $input, array $params, Parser $parser, PPFrame $frame ): string {
		$types = array_filter( (array)( $params['types'] ?? [] ) );
		if ( !$types && !empty( $params['type'] ) ) {
			$types = [ $params['type'] ];
		}
		$types = array_values( array_intersect( $types, $this->taskTypeRegistry->getKeys() ) );

		return Html::element( 'div', [
			'class' => 'uto-mytasks',
			'data-types' => implode( ',', $types ),
		] );
	}
}
