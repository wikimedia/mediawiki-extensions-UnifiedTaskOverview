<?php

use MediaWiki\MainConfigNames;
use MediaWiki\Maintenance\LoggedUpdateMaintenance;
use MediaWiki\WikiMap\WikiMap;

$IP = getenv( 'MW_INSTALL_PATH' );
if ( $IP === false ) {
	$IP = __DIR__ . '/../../..';
}
require_once "$IP/maintenance/Maintenance.php";

class PopulateUtoTasksActor extends LoggedUpdateMaintenance {

	public function __construct() {
		parent::__construct();
		$this->addDescription( 'Populates uto_tasks.uto_actor_id from uto_tasks.uto_user_id' );
		$this->setBatchSize( 100 );
		$this->requireExtension( 'UnifiedTaskOverview' );
	}

	/**
	 * @return string
	 */
	protected function getUpdateKey() {
		return 'UnifiedTaskOverview-' . __CLASS__;
	}

	/**
	 * @return bool
	 */
	protected function doDBUpdates() {
		$dbw = $this->getPrimaryDB();
		if ( !$dbw->fieldExists( 'uto_tasks', 'uto_actor_id', __METHOD__ ) ) {
			$this->output( "Field uto_tasks.uto_actor_id does not exist, run update.php first\n" );
			return false;
		}

		// `uto_tasks` may be shared across farm instances. Actor IDs are only valid against the `actor`
		// table holding the users: if `uto_tasks` is shared, but `actor` is not, only populate own rows
		$baseConds = [];
		$sharedDB = $this->getConfig()->get( MainConfigNames::SharedDB );
		$sharedTables = $this->getConfig()->get( MainConfigNames::SharedTables );
		if (
			$sharedDB &&
			in_array( 'uto_tasks', $sharedTables ) &&
			!in_array( 'actor', $sharedTables )
		) {
			$baseConds['uto_wiki_id'] = WikiMap::getCurrentWikiId();
		}

		$userIdentityLookup = $this->getServiceContainer()->getUserIdentityLookup();
		$actorNormalization = $this->getServiceContainer()->getActorNormalization();

		$updated = 0;
		$unknown = 0;
		$lastUserId = 0;
		while ( true ) {
			$userIds = $dbw->newSelectQueryBuilder()
				->select( 'uto_user_id' )
				->distinct()
				->from( 'uto_tasks' )
				->where( $baseConds )
				->andWhere( [
					'uto_actor_id' => 0,
					$dbw->expr( 'uto_user_id', '>', $lastUserId ),
				] )
				->orderBy( 'uto_user_id' )
				->limit( $this->getBatchSize() )
				->caller( __METHOD__ )
				->fetchFieldValues();
			if ( !$userIds ) {
				break;
			}
			foreach ( $userIds as $userId ) {
				$lastUserId = (int)$userId;
				$user = $userIdentityLookup->getUserIdentityByUserId( $lastUserId );
				if ( !$user ) {
					$this->output( "User with ID $lastUserId does not exist, skipping\n" );
					$unknown++;
					continue;
				}
				$actorId = $actorNormalization->acquireActorId( $user, $dbw );
				$dbw->newUpdateQueryBuilder()
					->update( 'uto_tasks' )
					->set( [ 'uto_actor_id' => $actorId ] )
					->where( $baseConds )
					->andWhere( [ 'uto_user_id' => $lastUserId, 'uto_actor_id' => 0 ] )
					->caller( __METHOD__ )
					->execute();
				$updated += $dbw->affectedRows();
			}
			$this->waitForReplication();
		}

		$this->output( "Populated uto_actor_id for $updated rows, $unknown unknown user IDs skipped\n" );
		return true;
	}
}

$maintClass = PopulateUtoTasksActor::class;
require_once RUN_MAINTENANCE_IF_MAIN;
