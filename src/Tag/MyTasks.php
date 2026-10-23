<?php

namespace MediaWiki\Extension\UnifiedTaskOverview\Tag;

use MediaWiki\Extension\UnifiedTaskOverview\Tag\Handler\MyTasksHandler;
use MediaWiki\Extension\UnifiedTaskOverview\TaskType;
use MediaWiki\Extension\UnifiedTaskOverview\TaskTypeRegistry;
use MediaWiki\MediaWikiServices;
use MediaWiki\Message\Message;
use MWStake\MediaWiki\Component\FormEngine\StandaloneFormSpecification;
use MWStake\MediaWiki\Component\GenericTagHandler\ClientTagSpecification;
use MWStake\MediaWiki\Component\GenericTagHandler\GenericTag;
use MWStake\MediaWiki\Component\GenericTagHandler\ITagHandler;
use MWStake\MediaWiki\Component\GenericTagHandler\MarkerType;
use MWStake\MediaWiki\Component\InputProcessor\Processor\KeywordListValue;
use MWStake\MediaWiki\Component\InputProcessor\Processor\KeywordValue;

/**
 * Lists the open tasks the current user is assigned to, from all namespaces and all
 * wikis. The "types" attribute restricts the list to the given types of task, as
 * registered in the TaskTypeRegistry.
 */
class MyTasks extends GenericTag {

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
	public function getTagNames(): array {
		return [ 'mytasks' ];
	}

	/**
	 * @inheritDoc
	 */
	public function hasContent(): bool {
		return false;
	}

	/**
	 * @inheritDoc
	 */
	public function getMarkerType(): MarkerType {
		return new MarkerType\NoWiki();
	}

	/**
	 * @inheritDoc
	 */
	public function getContainerElementName(): ?string {
		return 'div';
	}

	/**
	 * @inheritDoc
	 */
	public function getHandler( MediaWikiServices $services ): ITagHandler {
		return new MyTasksHandler( $this->taskTypeRegistry );
	}

	/**
	 * "type" is the single type of task the tag took before it could show several. It is
	 * still honoured if "types" is not set, and the inspector replaces it with "types".
	 *
	 * @inheritDoc
	 */
	public function getParamDefinition(): ?array {
		$keys = $this->taskTypeRegistry->getKeys();

		return [
			'types' => ( new KeywordListValue() )
				->setKeywords( $keys )
				->setListSeparator( ',' )
				->setDefaultValue( [] ),
			'type' => ( new KeywordValue() )
				->setKeywords( $keys )
				->setDefaultValue( '' ),
		];
	}

	/**
	 * The rendered markup is an empty container only - the actual data is loaded
	 * client-side for the viewing user, so the parser cache can be kept.
	 *
	 * @inheritDoc
	 */
	public function shouldDisableParserCache(): bool {
		return false;
	}

	/**
	 * @inheritDoc
	 */
	public function getResourceLoaderModules(): ?array {
		return [ 'ext.unifiedTaskOverview.tag.mytasks' ];
	}

	/**
	 * The types may bring styles of their own, e.g. for the editor placeholder
	 *
	 * @inheritDoc
	 */
	public function getResourceLoaderModuleStyles(): ?array {
		return array_merge(
			[ 'ext.unifiedTaskOverview.tag.mytasks.styles' ],
			$this->taskTypeRegistry->getStyleModules()
		);
	}

	/**
	 * The droplets insert the tag for a type of task each, and the inspector lets
	 * editors combine any of them in one list.
	 *
	 * @inheritDoc
	 */
	public function getClientTagSpecification(): ClientTagSpecification|null {
		$formSpec = new StandaloneFormSpecification();
		$formSpec->setItems( [
			[
				'type' => 'menutag_multiselect',
				'name' => 'types',
				'labelAlign' => 'top',
				'label' => Message::newFromKey( 'unifiedtaskoverview-mytasks-attr-types-label' )->text(),
				'help' => Message::newFromKey( 'unifiedtaskoverview-mytasks-attr-types-help' )->text(),
				'options' => array_values( array_map( static function ( TaskType $type ): array {
					return [
						'data' => $type->key,
						'label' => $type->getLabel()->text(),
					];
				}, $this->taskTypeRegistry->getTypes() ) ),
				'widget_allowArbitrary' => false,
				'widget_$overlay' => true,
			],
		] );

		return new ClientTagSpecification(
			'MyTasks',
			Message::newFromKey( 'unifiedtaskoverview-mytasks-desc' ),
			$formSpec,
			Message::newFromKey( 'unifiedtaskoverview-mytasks-title' )
		);
	}
}
