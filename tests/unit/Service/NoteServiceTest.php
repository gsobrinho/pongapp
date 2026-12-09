<?php

namespace OCA\PongApp\Tests;

use OCA\PongApp\AppInfo\Application;

class NoteServiceTest extends \Test\TestCase {

	public function testDummy() {
		$app = new Application();
		$this->assertEquals('pongapp', $app::APP_ID);
	}
}
