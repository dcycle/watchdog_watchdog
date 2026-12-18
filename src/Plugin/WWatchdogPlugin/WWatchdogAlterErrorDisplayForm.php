<?php

namespace Drupal\watchdog_watchdog\Plugin\WWatchdogPlugin;

use Drupal\watchdog_watchdog\Utilities\DependencyInjectionTrait;
use Drupal\watchdog_watchdog\WWatchdogPlugin\WWatchdogPluginBase;

/**
 * Displays the latest intercepted error on the watchdog configuration page.
 *
 * This plugin adds an information section to:
 *
 * /admin/config/development/logging
 *
 * The section displays:
 * - Whether an error has been intercepted.
 * - The time of the latest intercepted error.
 * - The error description.
 * - The error backtrace, when available.
 *
 * Translation functionality is inherited from WWatchdogPluginBase.
 *
 * @WWatchdogPluginAnnotation(
 *   id = "watchdog_watchdog_error_display_form",
 *   description = @Translation("Displays the latest error form."),
 *   weight = -100,
 * )
 */
class WWatchdogAlterErrorDisplayForm extends WWatchdogPluginBase {

  use DependencyInjectionTrait;

  /**
   * {@inheritdoc}
   *
   * Alters the watchdog configuration form to display the latest error.
   *
   * @param array $form
   *   The Drupal Form API render array, passed by reference.
   */
  public function formAlter(array &$form) {
    // Retrieve the latest intercepted watchdog event.
    $lastEvent = $this->wWatchdog()->lastEvent();

    // Determine whether an error has been intercepted.
    $errorExists = $lastEvent->report();

    // Add an expandable details section to the configuration form.
    $form['advanced'] = [
      '#type' => 'details',
      '#title' => $errorExists
        ? $this->t('Watchdog Watchdog has intercepted an error on @time', [
          '@time' => $lastEvent->humanTime(),
        ])
        : $this->t('Watchdog Watchdog has not intercepted any errors'),
      '#open' => FALSE,
    ];

    // Display the latest error description.
    $form['advanced']['description'] = [
      '#type' => 'markup',
      '#markup' => $lastEvent->requirementsValue(),
    ];

    // Display the error backtrace when available.
    if ($backtrace = $lastEvent->backtrace()) {
      $form['advanced']['backtrace'] = $this->backtrace($backtrace);
    }
  }

  /**
   * Builds a Form API table containing the error backtrace.
   *
   * Each row represents one entry from PHP's debug_backtrace().
   *
   * The table contains:
   * - File: The file where the function was called.
   * - Line: The corresponding line number.
   * - Function: The class and function name, when available.
   *
   * @param array $backtrace
   *   The backtrace returned by PHP's debug_backtrace().
   *
   * @return array
   *   A Drupal Form API table render array.
   */
  public function backtrace(array $backtrace): array {
    // Define the backtrace table structure.
    $ret = [
      '#type' => 'table',
      '#caption' => $this->t(
        'Backtrace. To reset, run drush ev "watchdog_watchdog()->reset()"'
      ),
      '#header' => [
        $this->t('File'),
        $this->t('Line'),
        $this->t('Function'),
      ],
    ];

    // Build a table row for each backtrace entry.
    $i = 0;

    foreach ($backtrace as $line) {
      ++$i;

      // Display the source file.
      $ret[$i]['file'] = [
        '#type' => 'markup',
        '#markup' => $this->get(['file'], $line),
      ];

      // Display the source line number.
      $ret[$i]['line'] = [
        '#type' => 'markup',
        '#markup' => $this->get(['line'], $line),
      ];

      // Display the class and function name.
      $ret[$i]['function'] = [
        '#type' => 'markup',
        '#markup' => $this->get(['class', 'function'], $line),
      ];
    }

    return $ret;
  }

  /**
   * Retrieves selected values from a PHP backtrace entry.
   *
   * Multiple requested values are joined using a colon.
   * If none of the requested keys exist, a translated "n/a" is returned.
   *
   * Examples:
   * - get(['file'], $line) returns the source file.
   * - get(['line'], $line) returns the source line number.
   * - get(['class', 'function'], $line) returns ClassName:functionName.
   *
   * @param array $keys
   *   The keys to retrieve from the backtrace entry.
   *
   * @param array $line
   *   A single entry from PHP's debug_backtrace().
   *
   * @return string
   *   The requested values joined by a colon, or "n/a" if unavailable.
   */
  public function get(array $keys, array $line): string {
    $ret = [];

    // Collect all requested keys that exist in the backtrace entry.
    foreach ($keys as $key) {
      if (array_key_exists($key, $line)) {
        $ret[] = $line[$key];
      }
    }

    // Return the collected values or a translated fallback.
    return $ret ? implode(':', $ret) : $this->t('n/a');
  }

}
