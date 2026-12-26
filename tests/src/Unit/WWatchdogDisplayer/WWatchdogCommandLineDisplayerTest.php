<?php

namespace Drupal\Tests\watchdog_watchdog\Unit\WWatchdogDisplayer;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Drupal\watchdog_watchdog\WWatchdogDisplayer\WWatchdogCommandLineDisplayer;

/**
 * Test WWatchdogCommandLineDisplayer.
 *
 * @group watchdog_watchdog
 */
#[Group('watchdog_watchdog')]
class WWatchdogCommandLineDisplayerTest extends TestCase {

  /**
   * Smoke test.
   */
  public function testSmoke() {
    $object = $this->getMockBuilder(WWatchdogCommandLineDisplayer::class)
      ->onlyMethods([])
      ->disableOriginalConstructor()
      ->getMock();

    $this->assertTrue(is_object($object));
  }

}
