<?php

namespace Drupal\watchdog_watchdog\SelfTester;

use Drupal\Core\Logger\LoggerChannelFactoryInterface;
use Drupal\Core\Utility\Error;
use Drupal\watchdog_watchdog\WWatchdog;

/**
 * Run tests on a running environment.
 */
class SelfTester {

  /**
   * The injected watchdog_watchdog service.
   *
   * @var \Drupal\watchdog_watchdog\WWatchdog
   */
  protected $wWatchdog;

  /**
   * Logger Factory.
   *
   * @var \Drupal\Core\Logger\LoggerChannelInterface
   */
  protected $loggerFactory;

  /**
   * Class constructor.
   *
   * @param \Drupal\watchdog_watchdog\WWatchdog $wWatchdog
   *   The injected watchdog_watchdog service.
   * @param \Drupal\Core\Logger\LoggerChannelFactoryInterface $loggerFactory
   *   The injected loggerFactory.
   */
  public function __construct(WWatchdog $wWatchdog, LoggerChannelFactoryInterface $loggerFactory) {
    $this->wWatchdog = $wWatchdog;
    $this->loggerFactory = $loggerFactory->get('watchdog_watchdog');
  }

  /**
   * Print some test result to screen.
   */
  public function print($mixed) {
    if (is_string($mixed)) {
      print_r($mixed . PHP_EOL);
    }
    else {
      print_r($mixed);
    }
  }

  /**
   * Run some self-tests on this module.
   */
  public function selfTest() {
    $this->print('Starting self-test');
    $num_plugins = count($this->wWatchdog->plugins());
    $expecting = 2;
    if ($num_plugins != $expecting) {
      $this->print('Error: we expect to have ' . $expecting . ' plugin, we have ' . $num_plugins);
      exit(1);
    }

    $this->wWatchdog->reset();

    $this->assertAndReset(new ExpectationNothingToReport());

    $this->tryWithError();

    $this->tryWithException();

    $this->tryWithTwoErrors();

    $this->print('Ending self-test');
  }

  /**
   * Make sure the requirements appear as expected, then reset.
   *
   * @param \Drupal\watchdog_watchdog\SelfTester\ExpectationInterface $expectation
   *   An expectation of what this requirement should contain.
   */
  public function assertAndReset(ExpectationInterface $expectation) {
    $this->print($requirements = $this->requirements());
    $expectation->check($requirements, $this->wWatchdog->lastEvent()->backtrace(), function (string $str): void {
      $this->print($str);
    });
    $this->wWatchdog->reset();
  }

  /**
   * Get the requirements.
   *
   * Use strings instead of markup elements, so we can print them to the
   * console.
   *
   * @return array
   *   The requirements as an array.
   */
  public function requirements() : array {
    $candidate = $this->wWatchdog->hookRequirements();

    foreach (['title', 'description', 'value'] as $key) {
      $candidate['watchdog_watchdog'][$key] = strval($candidate['watchdog_watchdog'][$key]);
    }

    // The severity is an enum as of Drupal 11.2, and an int before that.
    $severity = $candidate['watchdog_watchdog']['severity'];
    $candidate['watchdog_watchdog']['severity'] = $severity instanceof \BackedEnum ? $severity->value : $severity;

    return $candidate;
  }

  /**
   * Self test the system with an error.
   */
  public function tryWithError() {
    $this->loggerFactory->error('Hello, this is an error.');
    $this->assertAndReset(new ExpectationError());
  }

  /**
   * Self test the system with an exception.
   */
  public function tryWithException() {
    $decoded = Error::decodeException(new \Exception('hello, this is an exception.'));
    $this->loggerFactory->error('%type: @message in %function (line %line of %file).', $decoded);
    $this->assertAndReset(new ExpectationException());
  }

  /**
   * Make sure only the first in a series of errors is remembered.
   */
  public function tryWithTwoErrors() {
    $this->loggerFactory->error('This is the first error.');
    $this->loggerFactory->error('This is the second error.');
    $message = $this->wWatchdog->lastEvent()->toArray()['message'] ?? '';
    if ($message != 'This is the first error.') {
      $this->print('Error: expected the first error to be remembered, got: ' . $message);
      exit(1);
    }
    $this->print('Only the first error is remembered, as expected.');
    $this->assertAndReset(new ExpectationError());
  }

}
