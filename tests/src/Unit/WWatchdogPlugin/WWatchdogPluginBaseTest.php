<?php

namespace Drupal\Tests\watchdog_watchdog\Unit\WWatchdogPlugin;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Drupal\watchdog_watchdog\WWatchdogPlugin\WWatchdogPluginBase;

/**
 * Test WWatchdogPluginBase.
 *
 * @group watchdog_watchdog
 */
#[Group('watchdog_watchdog')]
class WWatchdogPluginBaseTest extends TestCase {

  /**
   * Smoke test.
   */
  public function testSmoke() {
    $object = $this->getMockBuilder(WWatchdogPluginBase::class)
      ->onlyMethods([])
      ->disableOriginalConstructor()
      ->getMock();

    $this->assertTrue(is_object($object));
  }

}
