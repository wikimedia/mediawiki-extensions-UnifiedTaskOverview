<?php

namespace MediaWiki\Extension\UnifiedTaskOverview;

use MediaWiki\Message\Message;

/**
 * A kind of task an integrating extension feeds into the overview, as registered in the
 * "UnifiedTaskOverviewTaskTypeRegistry" attribute. See README.md for the format.
 */
final class TaskType {

	/**
	 * @param string $key Key of the type, as used in the "types" attribute of <mytasks>
	 * @param string[] $prefixes Task types (ITaskDescriptor::getType()) starting with one
	 *  of these are of this type
	 * @param string $labelMsg Message key naming the type in plural, e.g. "Tasks"
	 * @param string $itemLabelMsg Message key naming a single task of the type, e.g. "Task"
	 * @param bool $headerIsTask Whether the header of a task names the task itself and not
	 *  the page it belongs to
	 * @param string[] $styles Style modules of the type, e.g. for the droplet icon and the
	 *  editor placeholder of a list showing this type only
	 * @param array|null $droplet Droplet inserting a list preset to this type, null for none
	 */
	public function __construct(
		public readonly string $key,
		public readonly array $prefixes,
		public readonly string $labelMsg,
		public readonly string $itemLabelMsg,
		public readonly bool $headerIsTask,
		public readonly array $styles,
		public readonly ?array $droplet
	) {
	}

	/**
	 * @return Message
	 */
	public function getLabel(): Message {
		return Message::newFromKey( $this->labelMsg );
	}

	/**
	 * @return Message
	 */
	public function getItemLabel(): Message {
		return Message::newFromKey( $this->itemLabelMsg );
	}
}
