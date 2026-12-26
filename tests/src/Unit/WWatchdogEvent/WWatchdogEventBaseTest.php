<?php

namespace Drupal\Tests\watchdog_watchdog\Unit\WWatchdogEvent;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Drupal\watchdog_watchdog\WWatchdogEvent\WWatchdogEventBase;

/**
 * Test WWatchdogEventBase.
 *
 * @group watchdog_watchdog
 */
#[Group('watchdog_watchdog')]
class WWatchdogEventBaseTest extends TestCase {

  /**
   * Smoke test.
   */
  public function testSmoke() {
    $object = $this->getMockBuilder(WWatchdogEventBase::class)
      ->onlyMethods([])
      ->disableOriginalConstructor()
      ->getMock();

    $this->assertTrue(is_object($object));
  }

}
