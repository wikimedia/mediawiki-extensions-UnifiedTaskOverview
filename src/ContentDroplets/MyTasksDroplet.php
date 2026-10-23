<?php

namespace MediaWiki\Extension\UnifiedTaskOverview\ContentDroplets;

use MediaWiki\Extension\ContentDroplets\Droplet\TagDroplet;
use MediaWiki\Extension\UnifiedTaskOverview\TaskType;
use MediaWiki\Message\Message;

/**
 * Inserts the <mytasks> tag for one type of task. Every type that registers a droplet
 * gets one of its own, so the list starts out with the type the editor picked; the
 * inspector then lets them add more.
 */
class MyTasksDroplet extends TagDroplet {

	/**
	 * Icon of droplets that do not bring one of their own
	 */
	private const DEFAULT_ICON = 'droplet-mytasks';

	/**
	 * @param TaskType $type
	 */
	public function __construct(
		private readonly TaskType $type
	) {
	}

	/**
	 * @inheritDoc
	 */
	public function getName(): Message {
		return Message::newFromKey( $this->type->droplet['name'] );
	}

	/**
	 * @inheritDoc
	 */
	public function getDescription(): Message {
		return Message::newFromKey( $this->type->droplet['description'] ?? $this->type->droplet['name'] );
	}

	/**
	 * @inheritDoc
	 */
	public function getIcon(): string {
		return $this->type->droplet['icon'] ?? self::DEFAULT_ICON;
	}

	/**
	 * Featured droplets are also offered on the "Featured" tab of the droplet dialog
	 *
	 * @return array
	 */
	public function getCategories(): array {
		$categories = [ 'content', 'lists', 'data' ];
		if ( !empty( $this->type->droplet['featured'] ) ) {
			$categories[] = 'featured';
		}

		return $categories;
	}

	/**
	 * @return string
	 */
	protected function getTagName(): string {
		return 'mytasks';
	}

	/**
	 * @return array
	 */
	protected function getAttributes(): array {
		return [ 'types' => $this->type->key ];
	}

	/**
	 * @return bool
	 */
	protected function hasContent(): bool {
		return false;
	}

	/**
	 * @return array
	 */
	public function getRLModules(): array {
		return array_merge( [ 'ext.unifiedTaskOverview.tag.mytasks.styles' ], $this->type->styles );
	}

	/**
	 * Opens the inspector of the tag preset to the type of this droplet, see
	 * resources/ve/MyTasksDefinition.js
	 *
	 * @return string|null
	 */
	public function getVeCommand(): ?string {
		return "mytasks-{$this->type->key}Command";
	}
}
