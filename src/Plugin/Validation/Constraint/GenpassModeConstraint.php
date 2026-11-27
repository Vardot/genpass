<?php

namespace Drupal\genpass\Plugin\Validation\Constraint;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\Core\Validation\Attribute\Constraint;
use Symfony\Component\Validator\Constraint as SymfonyConstraint;

/**
 * Checks the Genpass mode is compatible with system configuration.
 */
#[Constraint(
  id: 'GenpassMode',
  label: new TranslatableMarkup(
    'Genpass Mode interlock constraint',
    [],
    ['context' => 'Validation']
  ),
  type: 'integer'
)]
class GenpassModeConstraint extends SymfonyConstraint {

  /**
   * Error message when genpass_mode chosen is not compatible with verify_email.
   *
   * @var string
   */
  public $incompatibleSettings = 'User password entry option %chosen is not available when email verification is enabled.';

  /**
   * Variable mode to operate this constraint in.
   *
   * @var string
   */
  public $operationMode = 'genpass_mode';

  /**
   * Constructs a new GenpassModeConstraint object.
   *
   * @param mixed $options
   *   (optional) The options array, as older Drupal cores pass them.
   * @param string|null $operationMode
   *   (optional) The variable mode to operate this constraint in.
   * @param array|null $groups
   *   (optional) The validation groups.
   * @param mixed $payload
   *   (optional) The domain-specific data.
   */
  public function __construct(
    mixed $options = NULL,
    ?string $operationMode = NULL,
    ?array $groups = NULL,
    mixed $payload = NULL,
  ) {
    if (is_array($options)) {
      $operationMode ??= $options['operationMode'] ?? NULL;
      $groups ??= $options['groups'] ?? NULL;
      $payload ??= $options['payload'] ?? NULL;
    }
    $this->operationMode = $operationMode ?? $this->operationMode;

    // Since symfony/validator 7.4 the base class must not evaluate options.
    parent::__construct(NULL, $groups, $payload);
  }

}
