<?php

declare(strict_types=1);

namespace Drupal\genpass_test\Hook;

use Drupal\Core\Hook\Attribute\Hook;
use Drupal\genpass\GenpassInterface;
use Drupal\genpass\Hook\FormAlter;

/**
 * Hook implementations for genpass_test.
 */
class GenpassTestHooks {

  /**
   * Testing mode for sets alter.
   *
   * @var string
   */
  protected string $testAlterMode = 'default';

  /**
   * Count of the number of times methods are called.
   *
   * @var int
   */
  protected int $testCallCount = 0;

  /**
   * Constructs a new GenpassTestHooks object.
   */
  public function __construct(
    protected FormAlter $genpassFormAlter,
  ) {}

  /**
   * Implements hook_genpass_character_sets_alter().
   */
  #[Hook('genpass_character_sets_alter')]
  public function genpassCharacterSetsAlter(array &$character_sets): void {

    // Increment call count.
    $this->testCallCount++;

    // Alter the character sets as configured.
    switch ($this->testAlterMode) {
      case 'too_short':
        // Alter the character sets to make it too short for anything useful.
        $character_sets['lower_letters'] = 'abcd';
        unset($character_sets['upper_letters']);
        unset($character_sets['digits']);
        unset($character_sets['special']);
        break;

      case 'not_array':
        $character_sets = implode(',', $character_sets);
        break;

      default:
        // Do not alter the character sets.
        break;
    }
  }

  /**
   * Implements hook_genpass_user_forms().
   */
  #[Hook('genpass_user_forms')]
  public function genpassUserForms(): array {
    // Provide a custom form id.
    return [
      'genpass_test_user_hook_form' => [
        'genpass_mode' => GenpassInterface::PASSWORD_RESTRICTED,
        'genpass_admin_mode' => GenpassInterface::PASSWORD_ADMIN_SHOW,
        'genpass_display' => GenpassInterface::PASSWORD_DISPLAY_NONE,
        'genpass_password_field' => [
          [
            'fields_wrapper',
            'credential_pass',
          ],
        ],
        'genpass_notify_item' => [
          // @todo Should be able to set this to FALSE and it be used. At
          // present it would be considered empty and set to default value.
          'does_not_exist',
        ],
      ],
    ];
  }

  /**
   * Implements hook_genpass_user_forms_alter().
   */
  #[Hook('genpass_user_forms_alter')]
  public function genpassUserFormsAlter(array &$form_ids): void {

    // Increment call count.
    $this->testCallCount++;
    // Alter the user forms as configured.
    switch ($this->testAlterMode) {
      case 'remove_default_notify':
        // Remove the notify location information.
        $form_ids['user_register_form']['genpass_notify_item'] = [
          'does_not_exist',
        ];
        break;

      case 'remove_default_locations':
        // Remove both notify and password field locators for a default form.
        $form_ids['user_register_form']['genpass_password_field'] = [
          'does_not_exist',
        ];
        $form_ids['user_register_form']['genpass_notify_item'] = [
          'does_not_exist',
        ];
        break;

      case 'remove_default_form':
        // Remove the entire form.
        unset($form_ids['user_register_form']);
        break;

      case 'add_custom_form':
        // Add in the test form id.
        $form_ids['genpass_test_user_hook_alter_form'] = [
          'genpass_mode' => GenpassInterface::PASSWORD_RESTRICTED,
          'genpass_admin_mode' => GenpassInterface::PASSWORD_ADMIN_SHOW,
          'genpass_display' => GenpassInterface::PASSWORD_DISPLAY_NONE,
          'genpass_password_field' => [
                  [
                    'fields_wrapper_too',
                    'credential_pass_too',
                  ],
          ],
          'genpass_notify_item' => [
                  [
                    'other_wrap',
                    'inner_wrap',
                    'inform_tick',
                  ],
          ],
        ];
        break;

      // @todo Should this be something to guard against and thus test?
      case 'not_array':
        $form_ids = 'invalid_string_return';
        break;

      default:
        // Do not alter the userforms.
        break;
    }
  }

  /**
   * Set the charset alter mode.
   *
   * @param string $mode
   *   The valid mode to change to: default, too_short, not_array.
   *
   * @throws \InvalidArgumentException
   *   In the event that the given parameter is invalid.
   */
  public function setTestCharsetAlterMode(string $mode = 'default'): void {
    switch ($mode) {
      case 'default':
      case 'too_short':
      case 'not_array':
        $this->testAlterMode = $mode;
        break;

      default:
        throw new \InvalidArgumentException('Not a valid testing alter mode.');

    }
  }

  /**
   * Set the userform alter mode.
   *
   * Valid modes are: default, remove_default_notify, remove_default_locations,
   * remove_default_form, or add_custom_form.
   *
   * @param string $mode
   *   The valid mode to change to valid modes.
   *
   * @throws \Exception
   *   If the 'not_array' mode is given since this is not implemented.
   * @throws \InvalidArgumentException
   *   In the event the given mode is not valid.
   */
  public function setTestUserformAlterMode(string $mode = 'default'): void {
    // Reset the internal state when changing modes.
    $this->resetTestState();

    switch ($mode) {
      case 'default':
      case 'remove_default_notify':
      case 'remove_default_locations':
      case 'remove_default_form':
      case 'add_custom_form':
        $this->testAlterMode = $mode;
        break;

      case 'not_array':
        throw new \Exception('Not implemented.');

      default:
        throw new \InvalidArgumentException('Not a valid testing alter mode.');
    }

    // Reset static cache so that form_alter will use latest information.
    $this->genpassFormAlter->loadUserFormsInfo(TRUE);
  }

  /**
   * Return the number of times the charset or userforms hook has been called.
   *
   * @return int
   *   The number of times one of the counted methods has been called.
   */
  public function getTestCallCount(): int {
    return $this->testCallCount;
  }

  /**
   * Reset protected test values.
   */
  public function resetTestState(): void {
    $this->testAlterMode = 'default';
    $this->testCallCount = 0;
  }

}
