<?php

namespace Drupal\custom_group_pevb\Controller;

use Drupal\Core\Controller\ControllerBase;

/**
 * Class StyleGuideController.
 *
 * Provides a demo "style guide" page where Person cards
 * are rendered in a responsive Tailwind grid layout.
 *
 * This is mainly for front-end prototyping and UI demo purposes.
 */
class StyleGuideController extends ControllerBase {

  /**
   * Builds the Style Guide page.
   *
   * This method:
   *  1. Creates a single centered "Admin card" shown at the top.
   *  2. Generates 10 dummy "Person cards" displayed in a responsive grid.
   *
   * Each card uses the custom theme hook `person_card`.
   *
   * @return array
   *   A render array with an Admin card followed by a grid of Person cards.
   */
  public function index() {
    // ✅ Step 1: Create one Admin card at the top.
    $admin_card = [
      '#theme' => 'person_card',
      '#name' => "Admin User",
      '#role' => "Administrator",
      '#badge' => "Admin",
    // Static admin avatar.
      '#photo_url' => "https://i.pravatar.cc/150?img=admin",
      '#email' => "admin@example.com",
      '#phone' => "+1555000999",
    ];

    // Wrap the Admin card in a flex container so it's centered.
    $build['admin_card'] = [
      '#type' => 'container',
      '#attributes' => [
        'class' => [
          'flex',
          'justify-center',
    // Spacing below the admin card.
          'mb-10',
        ],
      ],
      'card' => $admin_card,
    ];

    // ✅ Step 2: Generate 10 dummy Person cards for the grid.
    $people = [];
    // Array of random role names.
    $roles = [
      'Paradigm Representative',
      'Backend Specialist',
      'DevOps Engineer',
      'Product Owner',
      'Scrum Master',
      'Data Analyst',
      'Security Expert',
      'Cloud Architect',
      'Mobile Developer',
      'Technical Writer',
      'Business Analyst'
    ];
    for ($i = 1; $i <= 10; $i++) {
      // Get a random role from the array
      $random_role = $roles[$i];
      $people[] = [
        '#theme' => 'person_card',
        '#name' => "Person $i",
        '#role' => $random_role,
        '#badge' => "Member",
        '#photo_url' => "https://i.pravatar.cc/150?img=$i",
        '#email' => "person$i@example.com",
        '#phone' => "+1555000$i",
      ];
    }

    // Render all Person cards in a Tailwind grid layout.
    $build['people_grid'] = [
      '#theme' => 'item_list',
      '#items' => $people,
      '#attributes' => [
        'class' => [
          'grid',
    // 1 column on mobile
          'grid-cols-1',
    // 2 columns on small screens
          'sm:grid-cols-2',
    // 3 columns on medium screens
          'md:grid-cols-3',
    // 3 columns on large screens
          'lg:grid-cols-3',
    // Spacing between cards.
          'gap-6',
        ],
      ],
    ];

    return $build;
  }

}
