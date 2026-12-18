<?php

namespace Drupal\watchdog_watchdog\Hook;

use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\watchdog_watchdog\WWatchdogAdminForm\WWatchdogAdminForm;

/**
 * Hook implementations for watchdog_watchdog.
 */
class WatchdogWatchdogHooks {

  /**
   * Constructs the hook implementation.
   *
   * @param \Drupal\watchdog_watchdog\WWatchdogAdminForm\WWatchdogAdminForm $watchdogAdminForm
   *   The watchdog admin form service.
   */
  public function __construct(
    protected WWatchdogAdminForm $watchdogAdminForm,
  ) {}

  /**
   * Implements hook_form_FORM_ID_alter().
   */
  #[Hook('form_system_logging_settings_alter')]
  public function formSystemLoggingSettingsAlter(
    array &$form,
    FormStateInterface $form_state,
    $form_id,
  ): void {
    $this->watchdogAdminForm->alter($form, $form_state);
  }

}
