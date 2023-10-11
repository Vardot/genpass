<?php

namespace Drupal\genpass;

/**
 * Thrown when the password character sets have been altered to be invalid.
 *
 * A character set must still be an array, and the concatenated string of all
 * sets must be greater then the requested password length.
 */
class InvalidCharacterSetsException extends \Exception {}
