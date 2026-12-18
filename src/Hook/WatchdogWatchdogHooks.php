<?php

namespace Drupal\watchdog_watchdog\Hook;

use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\watchdog_watchdog\WWatchdog;

/**
 * Hook implementations for watchdog_watchdog.
 */
class WatchdogWatchdogHooks {

  /**
   * Implements hook_form_FORM_ID_alter().
   */
  #[Hook('form_system_logging_settings_alter')]
  public function formSystemLoggingSettingsAlter(
    array &$form,
    FormStateInterface $form_state,
    $form_id
  ): void {
    \Drupal::service('watchdog_watchdog.form')
      ->alter($form, $form_state);
  }

}
