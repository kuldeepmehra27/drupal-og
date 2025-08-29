<?php

namespace Drupal\custom_group_pevb\Plugin\EntityViewBuilder;

use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Entity\EntityRepositoryInterface;
use Drupal\Core\Language\LanguageManagerInterface;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\Core\Session\AccountProxyInterface;
use Drupal\pluggable_entity_view_builder\EntityViewBuilderPluginAbstract;
use Drupal\og\OgMembershipInterface;
use Drupal\og\MembershipManagerInterface;
use Drupal\og\OgAccessInterface;
use Drupal\Core\Url;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides a PEVB plugin for Group nodes (Full view mode).
 *
 * @EntityViewBuilder(
 *   id = "node.group",
 *   label = @Translation("Group Subscription Greeting"),
 *   description = @Translation("Greets authenticated users and offers subscription."),
 *   entity_type = "node",
 *   bundle = "group",
 *   view_mode = "full"
 * )
 */
class NodeGroup extends EntityViewBuilderPluginAbstract implements ContainerFactoryPluginInterface {

  /**
   * The current user proxy.
   *
   * @var \Drupal\Core\Session\AccountProxyInterface
   */
  protected $currentUser;

  /**
   * The OG membership manager.
   *
   * @var \Drupal\og\MembershipManagerInterface
   */
  protected $membershipManager;

  /**
   * The OG access service.
   *
   * @var \Drupal\og\OgAccessInterface
   */
  protected $ogAccess;

  /**
   * {@inheritdoc}
   */
  public function __construct(
    array $configuration,
    $plugin_id,
    $plugin_definition,
    EntityTypeManagerInterface $entity_type_manager,
    AccountProxyInterface $current_user,
    EntityRepositoryInterface $entity_repository,
    LanguageManagerInterface $language_manager,
    MembershipManagerInterface $membership_manager,
    OgAccessInterface $og_access
  ) {
    parent::__construct(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $entity_type_manager,
      $current_user,
      $entity_repository,
      $language_manager
    );

    $this->currentUser = $current_user;
    $this->membershipManager = $membership_manager;
    $this->ogAccess = $og_access;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->get('entity_type.manager'),
      $container->get('current_user'),
      $container->get('entity.repository'),
      $container->get('language_manager'),
      $container->get('og.membership_manager'),
      $container->get('og.access')
    );
  }

  /**
   * Build the "Full" view mode for Group nodes.
   */
  public function buildFull(array $build, EntityInterface $entity): array {
    // Subscription route.
    $url = Url::fromRoute('og.subscribe', [
      'entity_type_id' => $entity->getEntityTypeId(),
      'group' => $entity->id(),
    ])->toString();

    // Case 1: Anonymous users.
    if ($this->currentUser->isAnonymous()) {
      $build['subscription_offer'] = [
        '#type' => 'container',
        '#attributes' => ['class' => ['anonymous-subscription-offer', 'p-4', 'mb-4', 'bg-gray-50', 'rounded', 'border']],
        'message' => [
          '#markup' => $this->t(
            'You must <a href="@login">log in</a> to subscribe. Visit the <a href="@group">group page</a> for more info.',
            [
              '@login' => Url::fromRoute('user.login')->toString(),
              '@group' => $url,
            ]
          ),
        ],
      ];
      return $build;
    }

    // Case 2: Authenticated users.
    $user = $this->entityTypeManager->getStorage('user')->load($this->currentUser->id());

    // Skip if already a member.
    $membership = $this->membershipManager->getMembership($entity, $user);
    $is_member = $membership && $membership->getState() === OgMembershipInterface::STATE_ACTIVE;
    if ($is_member) {
      // @codeCoverageIgnoreStart
      return $build;
      // @codeCoverageIgnoreEnd
    }

    // Use OG’s API to check subscription permission.
    $access = $this->ogAccess->userAccess($entity, 'subscribe', $user);
    if ($access->isAllowed()) {
      $build['subscription_offer'] = [
        '#theme' => 'subscription_modal',
        '#name' => $user->getDisplayName(),
        '#group' => $entity->label(),
        '#url' => $url,
      ];
    }

    return $build;
  }

}
