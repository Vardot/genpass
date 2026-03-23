<?php

declare(strict_types=1);

namespace Drupal\genpass\Plugin\Validation\Constraint;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\Core\Validation\Attribute\Constraint;
use Symfony\Component\Validator\Attribute\HasNamedArguments;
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
   * Constructs a new GenpassModeConstraint object.
   */
  #[HasNamedArguments]
  public function __construct(
    public string $message = 'User password entry option %chosen is not available when email verification is enabled.',
    public string $operationMode = 'genpass_mode',
    mixed ...$args,
  ) {
    parent::__construct(...$args);
  }

}
