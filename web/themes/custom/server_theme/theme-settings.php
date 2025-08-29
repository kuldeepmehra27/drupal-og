<?php

/**
 * @file
 * Theme settings form for server_themeStyle Bootstrap theme.
 */
use Drupal\Core\Form\FormState;

/**
 * Implements hook_form_system_theme_settings_alter().
 */
function server_theme_form_system_theme_settings_alter(array &$form, FormState $form_state): void {
  $form['theme_settings']['#open'] = FALSE;
  $form['logo']['#open'] = FALSE;
  $form['favicon']['#open'] = FALSE;

  $form['server_theme_tabs'] = [
    '#type' => 'vertical_tabs',
    '#prefix' => '<h2><small>' . t('Theme Settings') . '</small></h2>',
    '#weight' => -10,
  ];

  // Global configs
  $theme_colors = [
    'default' => t('Custom Theme Color'),
    'blue' => t('Blue'),
    'green' => t('Green'),
    'red' => t('Red'),
    'purple' => t('Purple'),
    'orange' => t('Orange'),
  ];
  $form['server_theme_global'] = [
    '#type' => 'details',
    '#title' => t('Global'),
    '#open' => FALSE,
    '#group' => 'server_theme_tabs',
  ];
  $form['server_theme_global']['theme_color'] = [
    '#type' => 'select',
    '#title' => t('Theme Color'),
    '#default_value' => theme_get_setting('theme_color'),
    '#options' => $theme_colors,
    '#description' => t('Select the main color scheme for your site. This will disable other background color options.'),
  ];
  $form['server_theme_global']['local_fonts'] = [
    '#type' => 'select',
    '#title' => t('System Fonts'),
    '#default_value' => theme_get_setting('local_fonts'),
    '#options' => [
      'none' => t('Default'),
      'helvetica' => t('Helvetica, "Trebuchet MS", Verdana, sans-serif'),
      'verdana' => t('Verdana, sans-serif'),
    ],
  ];
  $form['server_theme_global']['google_fonts'] = [
    '#type' => 'select',
    '#title' => t('Google Fonts'),
    '#default_value' => theme_get_setting('google_fonts'),
    '#options' => [
      'none' => t('None'),
      'open-sans' => t('Open Sans, sans-serif'),
      'roboto' => t('Roboto, sans-serif'),
      'lato' => t('Lato, sans-serif'),
      'poppins' => t('Poppins, sans-serif'),
    ],
  ];
  $form['server_theme_global']['global_icons'] = [
    '#type' => 'select',
    '#title' => t('Icon Fonts'),
    '#default_value' => theme_get_setting('global_icons'),
    '#options' => [
      'none' => t('None'),
      'fontawesome' => t('Font Awesome Icons'),
      'google-material' => t('Google Material Icons'),
      'bootstrap-icons' => t('Bootstrap Icons'),
    ],
  ];
  $form['server_theme_global']['global_icons_fontawesome'] = [
    '#type' => 'select',
    '#title' => t('Font Awesome Library'),
    '#default_value' => theme_get_setting('global_icons_fontawesome'),
    '#options' => [
      'fa_local' => t('Font Awesome From Local'),
      'fa_cdn' => t('Font Awesome From CDN'),
    ],
    '#states' => [
      'visible' => [
        [':input[name="global_icons"]' => ['value' => 'fontawesome']],
      ],
    ],
  ];
  $form['server_theme_global']['body_classes'] = [
    '#type' => 'textfield',
    '#title' => t('Body Classes'),
    '#placeholder' => t('Body Classes'),
    '#default_value' => theme_get_setting('body_classes'),
    '#description' => t('You can add your custom classes on the <strong>Body</strong> i.e: <em>"shadow border-bottom"</em>.'),
  ];
  $form['server_theme_global']['global_style'] = [
    '#type' => 'textarea',
    '#title' => t('Global Style'),
    '#placeholder' => t('Global CSS'),
    '#default_value' => theme_get_setting('global_style'),
  ];
  $background = [
    'bg-none' => t('bg-none'),
    'bg-white' => t('bg-white'),
    'bg-black' => t('bg-black'),
    'bg-light' => t('bg-light'),
    'bg-light-subtle' => t('bg-light-subtle'),
    'bg-dark' => t('bg-dark'),
    'bg-dark-subtle' => t('bg-dark-subtle'),
    'bg-primary' => t('bg-primary'),
    'bg-primary-subtle' => t('bg-primary-subtle'),
    'bg-secondary' => t('bg-secondary'),
    'bg-secondary-subtle' => t('bg-secondary-subtle'),
    'bg-success' => t('bg-success'),
    'bg-success-subtle' => t('bg-success-subtle'),
    'bg-danger' => t('bg-danger'),
    'bg-danger-subtle' => t('bg-danger-subtle'),
    'bg-warning' => t('bg-warning'),
    'bg-warning-subtle' => t('bg-warning-subtle'),
    'bg-info' => t('bg-info'),
    'bg-purple' => t('bg-purple'),
    'bg-purple-dark' => t('bg-purple-dark'),
    'bg-info-subtle' => t('bg-info-subtle'),
    'bg-transparent' => t('bg-transparent'),
  ];

  // Header configs
  $form['server_theme_header'] = [
    '#type' => 'details',
    '#title' => t('Header'),
    '#open' => FALSE,
    '#group' => 'server_theme_tabs',
  ];

  $form['server_theme_header']['header_position'] = [
    '#type' => 'select',
    '#title' => t('Header Position'),
    '#default_value' => theme_get_setting('header_position'),
    '#options' => [
      'header-normal' => t('Header Normal'),
      'sticky-top' => t('Header Sticky'),
    ],
  ];
  $form['server_theme_header']['header_style'] = [
    '#type' => 'select',
    '#title' => t('Header Styles'),
    '#default_value' => theme_get_setting('header_style'),
    '#options' => [
      'style-1' => t('Style 1'),
      'style-2' => t('Style 2'),
      'style-3' => t('Style 3'),
    ],
  ];
  $form['server_theme_header']['header_navbar_bg'] = [
    '#type' => 'select',
    '#title' => t('Header Navbar BG'),
    '#default_value' => theme_get_setting('header_navbar_bg'),
    '#options' => $background,
    '#states' => [
      'disabled' => [
        [':input[name="theme_color"]' => ['!value' => 'default']],
      ],
    ],
  ];
  $form['server_theme_header']['header_classes'] = [
    '#type' => 'textfield',
    '#title' => t('Header Classes'),
    '#placeholder' => t('Header Classes'),
    '#default_value' => theme_get_setting('header_classes'),
    '#description' => t('You can add your custom classes on the <strong>Header</strong> i.e: <em>"shadow border-bottom"</em>.'),
  ];

  // Footer configs
  $form['server_theme_footer'] = [
    '#type' => 'details',
    '#title' => t('Footer'),
    '#open' => FALSE,
    '#group' => 'server_theme_tabs',
  ];
  $form['server_theme_footer']['footer_bg'] = [
    '#type' => 'select',
    '#title' => t('Footer BG'),
    '#default_value' => theme_get_setting('footer_bg'),
    '#options' => $background,
    '#states' => [
      'disabled' => [
        [':input[name="theme_color"]' => ['!value' => 'default']],
      ],
    ],
  ];
  $form['server_theme_footer']['footer_classes'] = [
    '#type' => 'textfield',
    '#title' => t('Footer Classes'),
    '#placeholder' => t('Footer Classes'),
    '#default_value' => theme_get_setting('footer_classes'),
    '#description' => t('You can add your custom classes on the <strong>Footer</strong> i.e: <em>border-top border-4 border-danger text-light</em>.'),
  ];
  $form['server_theme_footer']['footer_top_classes'] = [
    '#type' => 'textfield',
    '#title' => t('Footer Top Classes'),
    '#placeholder' => t('Footer Top Classes'),
    '#default_value' => theme_get_setting('footer_top_classes'),
    '#description' => t('You can add your custom classes on the <strong>Footer Top</strong> i.e: <em>"py-4"</em>.'),
  ];
  $form['server_theme_footer']['footer_bottom_bg'] = [
    '#type' => 'select',
    '#title' => t('Footer Bottom BG'),
    '#default_value' => theme_get_setting('footer_bottom_bg'),
    '#options' => $background,
    '#states' => [
      'disabled' => [
        [':input[name="theme_color"]' => ['!value' => 'default']],
      ],
    ],
  ];
  $form['server_theme_footer']['footer_bottom_classes'] = [
    '#type' => 'textfield',
    '#title' => t('Footer Bottom Classes'),
    '#placeholder' => t('Footer Bottom Classes'),
    '#default_value' => theme_get_setting('footer_bottom_classes'),
    '#description' => t('You can add your custom classes on the <strong>Footer Bottom</strong> i.e: <em>"py-3 text-center small"</em>.'),
  ];
}
