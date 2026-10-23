<?php

namespace MediaWiki\Extension\UnifiedTaskOverview;

use MessageLocalizer;
use Psr\Log\LoggerInterface;

/**
 * Kinds of task the integrating extensions register in the
 * "UnifiedTaskOverviewTaskTypeRegistry" attribute. UnifiedTaskOverview itself knows none
 * of them; everything that differs between them comes from here.
 */
final class TaskTypeRegistry {

	/** @var TaskType[]|null */
	private ?array $types = null;

	/**
	 * @param array $registry Content of the attribute, keyed by type
	 * @param LoggerInterface $logger
	 */
	public function __construct(
		private readonly array $registry,
		private readonly LoggerInterface $logger
	) {
	}

	/**
	 * @return TaskType[] Keyed by type
	 */
	public function getTypes(): array {
		if ( $this->types === null ) {
			$this->types = [];
			foreach ( $this->registry as $key => $spec ) {
				$type = $this->makeType( (string)$key, $spec );
				if ( $type ) {
					$this->types[$type->key] = $type;
				}
			}
		}

		return $this->types;
	}

	/**
	 * @return string[]
	 */
	public function getKeys(): array {
		return array_keys( $this->getTypes() );
	}

	/**
	 * @param string $key
	 * @return TaskType|null
	 */
	public function getType( string $key ): ?TaskType {
		return $this->getTypes()[$key] ?? null;
	}

	/**
	 * @return string[] Style modules of all types
	 */
	public function getStyleModules(): array {
		$modules = [];
		foreach ( $this->getTypes() as $type ) {
			$modules = array_merge( $modules, $type->styles );
		}

		return array_values( array_unique( $modules ) );
	}

	/**
	 * What the client needs to know about the types - with the labels already in the
	 * language of the user, since the messages belong to the integrating extensions and
	 * cannot be listed in the modules of UnifiedTaskOverview.
	 *
	 * @param MessageLocalizer $localizer
	 * @return array
	 */
	public function getClientConfig( MessageLocalizer $localizer ): array {
		$types = [];
		foreach ( $this->getTypes() as $key => $type ) {
			$types[$key] = [
				'prefixes' => $type->prefixes,
				'label' => $localizer->msg( $type->labelMsg )->text(),
				'itemLabel' => $localizer->msg( $type->itemLabelMsg )->text(),
				'headerIsTask' => $type->headerIsTask,
				'hasDroplet' => $type->droplet !== null,
			];
		}

		return $types;
	}

	/**
	 * @param string $key
	 * @param mixed $spec
	 * @return TaskType|null
	 */
	private function makeType( string $key, mixed $spec ): ?TaskType {
		if (
			$key === '' || str_contains( $key, ',' ) ||
			!is_array( $spec ) || empty( $spec['prefixes'] ) || empty( $spec['label'] )
		) {
			$this->logger->warning( 'Invalid task type "{key}" in TaskTypeRegistry', [ 'key' => $key ] );
			return null;
		}

		$droplet = $spec['droplet'] ?? null;
		if ( $droplet !== null && ( !is_array( $droplet ) || empty( $droplet['name'] ) ) ) {
			$this->logger->warning( 'Invalid droplet of task type "{key}" in TaskTypeRegistry', [ 'key' => $key ] );
			$droplet = null;
		}

		return new TaskType(
			$key,
			array_values( (array)$spec['prefixes'] ),
			$spec['label'],
			$spec['itemLabel'] ?? $spec['label'],
			(bool)( $spec['headerIsTask'] ?? false ),
			array_values( (array)( $spec['styles'] ?? [] ) ),
			$droplet
		);
	}
}
