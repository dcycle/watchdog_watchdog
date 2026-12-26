<?php

namespace Drupal\Tests\watchdog_watchdog\Unit\Annotation;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Drupal\watchdog_watchdog\Annotation\WWatchdogPluginAnnotation;

/**
 * Test WWatchdogPluginAnnotation.
 *
 * @group watchdog_watchdog
 */
#[Group('watchdog_watchdog')]
class WWatchdogPluginAnnotationTest extends TestCase {

  /**
   * Smoke test.
   */
  public function testSmoke() {
    $object = $this->getMockBuilder(WWatchdogPluginAnnotation::class)
      // NULL = no methods are mocked; otherwise list the methods here.
      ->onlyMethods([])
      ->disableOriginalConstructor()
      ->getMock();

    $this->assertTrue(is_object($object));
  }

}
