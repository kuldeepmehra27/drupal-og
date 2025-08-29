<?php

namespace Drupal\Tests\custom_group_pevb\Kernel;

use Drupal\Core\Session\AnonymousUserSession;
use Drupal\KernelTests\KernelTestBase;
use Drupal\node\Entity\Node;
use Drupal\user\Entity\User;
use Drupal\og\Og;

/**
 * Kernel test for the NodeGroup EntityViewBuilder plugin.
 *
 * @group custom_group_pevb
 */
class NodeGroupTest extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'system',
    'user',
    'node',
    'field',
    'text',
    'filter',
    'options',
    'og',
    'custom_group_pevb',
    'pluggable_entity_view_builder',
  ];

  /**
   * A test group node.
   *
   * @var \Drupal\node\Entity\Node
   */
  protected $group;

  /**
   * A test authenticated user.
   *
   * @var \Drupal\user\Entity\User
   */
  protected $user;

  /**
   * The entity view builder.
   *
   * @var \Drupal\Core\Entity\EntityViewBuilderInterface
   */
  protected $viewBuilder;

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();

    // Install required config and schemas.
    $this->installConfig(['system', 'field', 'filter', 'node', 'og']);
    $this->installEntitySchema('user');
    $this->installEntitySchema('node');
    $this->installEntitySchema('og_membership');
    $this->installSchema('user', ['users_data']);

    // Create "group" content type.
    $this->container->get('entity_type.manager')
      ->getStorage('node_type')
      ->create([
        'type' => 'group',
        'name' => 'Group',
      ])
      ->save();

    // Mark as OG group type.
    if ($this->container->has('og.group_type_manager')) {
      $this->container->get('og.group_type_manager')->addGroup('node', 'group');
    }
    else {
      $this->container->get('entity_type.manager')
        ->getStorage('og_group_type')
        ->create([
          'id' => 'node-group',
          'entity_type' => 'node',
          'bundle' => 'group',
        ])
        ->save();
    }

    // Create group node.
    $this->group = Node::create([
      'type' => 'group',
      'title' => 'Test Group',
      'status' => 1,
    ]);
    $this->group->save();

    // Create user.
    $this->user = User::create([
      'name' => 'test_user',
      'status' => 1,
    ]);
    $this->user->save();

    // Get node view builder.
    $this->viewBuilder = $this->container->get('entity_type.manager')->getViewBuilder('node');
  }

  /**
   * Test anonymous users see login message.
   */
  public function testAnonymousUserSeesLoginMessage() {
    $anon = new AnonymousUserSession();
    $this->container->get('current_user')->setAccount($anon);
    \Drupal::setContainer($this->container);

    // Call the PEVB plugin directly instead of full node view.
    $plugin = $this->container
      ->get('plugin.manager.pluggable_entity_view_builder.entity_view_builder')
      ->createInstance('node.group');

    $build = $plugin->buildFull([], $this->group);

    $this->assertArrayHasKey('subscription_offer', $build, 'Subscription offer is present for anonymous users.');
    $this->assertStringContainsString('log in', (string) $build['subscription_offer']['message']['#markup']);
  }

  /**
   * Test authenticated user with permission sees subscription modal.
   */
  public function testAuthenticatedUserSeesSubscriptionModal() {
    $this->container->get('current_user')->setAccount($this->user);
    \Drupal::setContainer($this->container);

    $build = $this->viewBuilder->view($this->group, 'full');
    $html = (string) \Drupal::service('renderer')->renderRoot($build);

    $this->assertStringContainsString('Subscribe to group', $html, 'User with permission sees subscription modal.');
  }

  /**
   * Test existing members do not see subscription modal.
   */
  public function testExistingMemberDoesNotSeeSubscriptionModal() {
    Og::createMembership($this->group, $this->user)->save();

    $this->container->get('current_user')->setAccount($this->user);
    \Drupal::setContainer($this->container);

    $build = $this->viewBuilder->view($this->group, 'full');
    $html = (string) \Drupal::service('renderer')->renderRoot($build);

    $this->assertStringNotContainsString('subscription_modal', $html, 'Members should not see subscription modal.');
  }

  /**
   * Case 1: Test anonymous users see login message.
   */
  public function testUserWithoutPermissionDoesNotSeeSubscriptionModal() {
    $this->container->get('current_user')->setAccount($this->user);
    \Drupal::setContainer($this->container);

    $build = $this->viewBuilder->view($this->group, 'full');
    $html = (string) \Drupal::service('renderer')->renderRoot($build);

    $this->assertStringNotContainsString('subscription_modal', $html, 'Users without permission do not see subscription modal.');
  }

  /**
   * Case 2a: Authenticated, not a member → should see subscription modal.
   */
  public function testAuthenticatedNonMemberSeesSubscriptionModal() {
    $this->container->get('current_user')->setAccount($this->user);
    \Drupal::setContainer($this->container);

    // Rebuild plugin AFTER user switch
    $plugin = \Drupal::service('plugin.manager.pluggable_entity_view_builder.entity_view_builder')
      ->createInstance('node.group');

    $build = $plugin->buildFull([], $this->group);
    $html = (string) \Drupal::service('renderer')->renderRoot($build);

    $this->assertStringContainsString('Test Group', $html, 'Custom subscription modal rendered.');
    $this->assertStringContainsString($this->user->getDisplayName(), $html, 'Modal shows user name.');
    $this->assertStringContainsString($this->group->label(), $html, 'Modal shows group label.');
  }

  /**
   * Case 2b: Authenticated, already member → should not see subscription offer.
   */
  public function testAuthenticatedMemberDoesNotSeeSubscriptionOffer() {
    // Add membership.
    Og::createMembership($this->group, $this->user)->save();

    $this->container->get('current_user')->setAccount($this->user);
    \Drupal::setContainer($this->container);

    $build = $this->viewBuilder->view($this->group, 'full');
    $html = (string) \Drupal::service('renderer')->renderRoot($build);

    $this->assertStringNotContainsString('subscription_modal', $html, 'Members should not see subscription modal.');
  }

  /**
   * Case 2c: Authenticated, user without permission → should not see subscription offer.
   */
  public function testAuthenticatedUserWithoutPermission() {
    $this->user->block(); // Simulate restricted user.
    $this->user->save();

    $this->container->get('current_user')->setAccount($this->user);
    \Drupal::setContainer($this->container);

    $build = $this->viewBuilder->view($this->group, 'full');
    $html = (string) \Drupal::service('renderer')->renderRoot($build);

    $this->assertStringNotContainsString('subscription_modal', $html, 'Users without permission should not see subscription modal.');
  }

}
