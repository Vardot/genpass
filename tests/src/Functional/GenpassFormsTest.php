<?php

declare(strict_types=1);

namespace Drupal\Tests\genpass\Functional;

use Drupal\Tests\BrowserTestBase;
use Drupal\genpass_test\Hook\GenpassTestHooks;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests functionality of the Generate Password custom forms integration.
 */
#[Group('genpass')]
#[RunTestsInSeparateProcesses]
class GenpassFormsTest extends BrowserTestBase {

  /**
   * {@inheritdoc}
   */
  protected bool $usesSuperUserAccessPolicy = FALSE;

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'user',
    'genpass',
    'genpass_test',
  ];

  /**
   * {@inheritdoc}
   */
  protected $defaultTheme = 'stark';

  /**
   * A user with "administer users" permissions.
   *
   * @var \Drupal\user\UserInterface
   */
  protected $adminUser;

  /**
   * The GenpassTest module Hooks service containing static variables.
   *
   * @var \Drupal\genpass_test\Hook\GenpassTestHooks
   */
  protected $genpassTestHooks;

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();

    $this->adminUser = $this->drupalCreateUser(['administer users']);
    $this->drupalLogin($this->adminUser);

    $this->genpassTestHooks = \Drupal::service(GenpassTestHooks::class);
  }

  /**
   * Test Generate Password alter user forms.
   */
  public function testGenpassUserForms(): void {

    // Get the normal user creation page and confirm alterations are present.
    $this->drupalGet('admin/people/create');
    $this->assertSession()->statusCodeEquals(200);
    $this->assertSession()->pageTextContains('If left blank, a password will be generated for you.');
    $this->assertSession()->pageTextContains('This is recommended when auto-generating the password; otherwise, neither you nor the new user will know the password.');

    // Alter the default forms to turn off notify altering.
    $this->genpassTestHooks->setTestUserformAlterMode('remove_default_notify');
    $this->drupalGet('admin/people/create');
    $this->assertSession()->pageTextContains('If left blank, a password will be generated for you.');
    $this->assertSession()->pageTextNotContains('This is recommended when auto-generating the password; otherwise, neither you nor the new user will know the password.');

    // Alter the default forms to turn off password altering.
    $this->genpassTestHooks
      ->setTestUserformAlterMode('remove_default_locations');
    $this->drupalGet('admin/people/create');
    $this->assertSession()->pageTextNotContains('If left blank, a password will be generated for you.');
    $this->assertSession()->pageTextNotContains('This is recommended when auto-generating the password; otherwise, neither you nor the new user will know the password.');

    // Alter the default form to remove it from all processing.
    $this->genpassTestHooks->setTestUserformAlterMode('remove_default_form');
    $this->drupalGet('admin/people/create');
    $this->assertSession()->pageTextNotContains('If left blank, a password will be generated for you.');
    $this->assertSession()->pageTextNotContains('This is recommended when auto-generating the password; otherwise, neither you nor the new user will know the password.');

    // Also test with custom form pages to make sure they're altered too.
    $this->genpassTestHooks->setTestUserformAlterMode('default');
    $this->drupalGet('genpass_test/user_hook_forms');
    $this->assertSession()->statusCodeEquals(200);
    $this->assertSession()->pageTextContains('If left blank, a password will be generated for you.');

    $this->drupalGet('genpass_test/user_hook_forms_alter');
    $this->assertSession()->statusCodeEquals(200);
    $this->assertSession()->pageTextNotContains('If left blank, a password will be generated for you.');

    $this->genpassTestHooks->setTestUserformAlterMode('add_custom_form');
    $this->drupalGet('genpass_test/user_hook_forms_alter');
    $this->assertSession()->statusCodeEquals(200);
    $this->assertSession()->pageTextContains('If left blank, a password will be generated for you.');
  }

}
