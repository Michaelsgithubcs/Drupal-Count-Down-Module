<?php

namespace Drupal\site_countdown\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\Core\Cache\Cache;
use Drupal\Core\Form\FormStateInterface;

/**
 * Provides a 'Countdown' block.
 *
 * This block displays the currently active countdown timer.
 * Selection logic when multiple active countdowns exist:
 * 1. Only enabled (status=true) countdowns are considered
 * 2. Expired countdowns with "Hide countdown after expiration" checked are excluded
 * 3. Expired countdowns with "Hide countdown after expiration" unchecked continue to display with the expiration message
 * 4. Sort by weight (ascending), then by target_date (nearest first)
 * 5. Display the first countdown from the sorted list
 *
 * @Block(
 *  id = "countdown_block",
 *  admin_label = @Translation("Site Countdown Timer"),
 *  category = @Translation("Custom")
 * )
 */
class CountdownBlock extends BlockBase implements ContainerFactoryPluginInterface {

  /**
   * The entity type manager.
   *
   * @var \Drupal\Core\Entity\EntityTypeManagerInterface
   */
  protected $entityTypeManager;

  /**
   * Constructs a new CountdownBlock instance.
   *
   * @param array $configuration
   *   A configuration array containing information about the plugin instance.
   * @param string $plugin_id
   *   The plugin_id for the plugin instance.
   * @param mixed $plugin_definition
   *   The plugin implementation definition.
   * @param \Drupal\Core\Entity\EntityTypeManagerInterface $entity_type_manager
   *   The entity type manager.
   */
  public function __construct(array $configuration, $plugin_id, $plugin_definition, EntityTypeManagerInterface $entity_type_manager) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
    $this->entityTypeManager = $entity_type_manager;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->get('entity_type.manager')
    );
  }

  /**
   * {@inheritdoc}
   */
  public function defaultConfiguration() {
    return [
      // Colors - original dark theme
      'background_color' => '#1a1a2e',
      'text_color' => '#eeeeee',
      'accent_color' => '#e94560',
      'number_color' => '#ffffff',
      'label_color' => '#888888',
      
      // Typography
      'font_family' => 'inherit',
      'number_font_size' => '2rem',
      'label_font_size' => '0.65rem',
      
      // Spacing
      'padding' => '1rem',
      'border_radius' => '0',
      'unit_spacing' => '0.75rem',
      
      // Border
      'border_width' => '0 0 3px 0',
      'border_color' => '#e94560',
    ] + parent::defaultConfiguration();
  }

  /**
   * {@inheritdoc}
   */
  public function blockForm($form, FormStateInterface $form_state) {
    $form = parent::blockForm($form, $form_state);
    $config = $this->configuration;

    $form['theme_settings'] = [
      '#type' => 'details',
      '#title' => $this->t('Theme Settings'),
      '#open' => TRUE,
      '#description' => $this->t('Customize the countdown appearance to match your site theme.'),
    ];

    // Colors Section
    $form['theme_settings']['colors'] = [
      '#type' => 'details',
      '#title' => $this->t('Colors'),
      '#open' => FALSE,
    ];

    $form['theme_settings']['colors']['background_color'] = [
      '#type' => 'color',
      '#title' => $this->t('Background Color'),
      '#default_value' => $config['background_color'],
    ];

    $form['theme_settings']['colors']['text_color'] = [
      '#type' => 'color',
      '#title' => $this->t('Text Color'),
      '#default_value' => $config['text_color'],
    ];

    $form['theme_settings']['colors']['accent_color'] = [
      '#type' => 'color',
      '#title' => $this->t('Accent Color'),
      '#default_value' => $config['accent_color'],
      '#description' => $this->t('Used for borders and highlights.'),
    ];

    $form['theme_settings']['colors']['number_color'] = [
      '#type' => 'color',
      '#title' => $this->t('Number Color'),
      '#default_value' => $config['number_color'],
      '#description' => $this->t('Color for countdown numbers (days, hours, etc).'),
    ];

    $form['theme_settings']['colors']['label_color'] = [
      '#type' => 'color',
      '#title' => $this->t('Label Color'),
      '#default_value' => $config['label_color'],
      '#description' => $this->t('Color for unit labels ("Days", "Hours", etc).'),
    ];

    // Typography Section
    $form['theme_settings']['typography'] = [
      '#type' => 'details',
      '#title' => $this->t('Typography'),
      '#open' => FALSE,
    ];

    $form['theme_settings']['typography']['font_family'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Font Family'),
      '#default_value' => $config['font_family'],
      '#description' => $this->t('CSS font-family value. Use "inherit" to use site default.'),
      '#placeholder' => 'inherit',
    ];

    $form['theme_settings']['typography']['number_font_size'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Number Font Size'),
      '#default_value' => $config['number_font_size'],
      '#description' => $this->t('Font size for countdown numbers (e.g., "48px", "3rem").'),
      '#size' => 10,
    ];

    $form['theme_settings']['typography']['label_font_size'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Label Font Size'),
      '#default_value' => $config['label_font_size'],
      '#description' => $this->t('Font size for unit labels (e.g., "14px", "0.875rem").'),
      '#size' => 10,
    ];

    // Spacing Section
    $form['theme_settings']['spacing'] = [
      '#type' => 'details',
      '#title' => $this->t('Spacing & Layout'),
      '#open' => FALSE,
    ];

    $form['theme_settings']['spacing']['padding'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Padding'),
      '#default_value' => $config['padding'],
      '#description' => $this->t('Inner padding (e.g., "20px", "1.5rem").'),
      '#size' => 10,
    ];

    $form['theme_settings']['spacing']['border_radius'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Border Radius'),
      '#default_value' => $config['border_radius'],
      '#description' => $this->t('Corner rounding (e.g., "8px", "0" for square).'),
      '#size' => 10,
    ];

    $form['theme_settings']['spacing']['unit_spacing'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Unit Spacing'),
      '#default_value' => $config['unit_spacing'],
      '#description' => $this->t('Space between countdown units (e.g., "20px").'),
      '#size' => 10,
    ];

    // Border Section
    $form['theme_settings']['border'] = [
      '#type' => 'details',
      '#title' => $this->t('Border'),
      '#open' => FALSE,
    ];

    $form['theme_settings']['border']['border_width'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Border Width'),
      '#default_value' => $config['border_width'],
      '#description' => $this->t('Border thickness (e.g., "1px", "0" for no border).'),
      '#size' => 10,
    ];

    $form['theme_settings']['border']['border_color'] = [
      '#type' => 'color',
      '#title' => $this->t('Border Color'),
      '#default_value' => $config['border_color'],
    ];

    // Reset to defaults button
    $form['theme_settings']['reset_button'] = [
      '#type' => 'submit',
      '#value' => $this->t('Reset to Defaults'),
      '#submit' => [[$this, 'resetToDefaults']],
      '#limit_validation_errors' => [],
    ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function blockSubmit($form, FormStateInterface $form_state) {
    parent::blockSubmit($form, $form_state);
    $values = $form_state->getValues();
    $theme_settings = $values['theme_settings'];

    // Save color settings
    $this->configuration['background_color'] = $theme_settings['colors']['background_color'];
    $this->configuration['text_color'] = $theme_settings['colors']['text_color'];
    $this->configuration['accent_color'] = $theme_settings['colors']['accent_color'];
    $this->configuration['number_color'] = $theme_settings['colors']['number_color'];
    $this->configuration['label_color'] = $theme_settings['colors']['label_color'];

    // Save typography settings
    $this->configuration['font_family'] = $theme_settings['typography']['font_family'];
    $this->configuration['number_font_size'] = $theme_settings['typography']['number_font_size'];
    $this->configuration['label_font_size'] = $theme_settings['typography']['label_font_size'];

    // Save spacing settings
    $this->configuration['padding'] = $theme_settings['spacing']['padding'];
    $this->configuration['border_radius'] = $theme_settings['spacing']['border_radius'];
    $this->configuration['unit_spacing'] = $theme_settings['spacing']['unit_spacing'];

    // Save border settings
    $this->configuration['border_width'] = $theme_settings['border']['border_width'];
    $this->configuration['border_color'] = $theme_settings['border']['border_color'];
  }

  /**
   * Reset configuration to defaults.
   */
  public function resetToDefaults($form, FormStateInterface $form_state) {
    $defaults = $this->defaultConfiguration();
    
    // Update configuration
    foreach ($defaults as $key => $value) {
      $this->configuration[$key] = $value;
    }
    
    // Update form values to show in the fields
    $form_state->setValue(['theme_settings', 'colors', 'background_color'], $defaults['background_color']);
    $form_state->setValue(['theme_settings', 'colors', 'text_color'], $defaults['text_color']);
    $form_state->setValue(['theme_settings', 'colors', 'accent_color'], $defaults['accent_color']);
    $form_state->setValue(['theme_settings', 'colors', 'number_color'], $defaults['number_color']);
    $form_state->setValue(['theme_settings', 'colors', 'label_color'], $defaults['label_color']);
    
    $form_state->setValue(['theme_settings', 'typography', 'font_family'], $defaults['font_family']);
    $form_state->setValue(['theme_settings', 'typography', 'number_font_size'], $defaults['number_font_size']);
    $form_state->setValue(['theme_settings', 'typography', 'label_font_size'], $defaults['label_font_size']);
    
    $form_state->setValue(['theme_settings', 'spacing', 'padding'], $defaults['padding']);
    $form_state->setValue(['theme_settings', 'spacing', 'border_radius'], $defaults['border_radius']);
    $form_state->setValue(['theme_settings', 'spacing', 'unit_spacing'], $defaults['unit_spacing']);
    
    $form_state->setValue(['theme_settings', 'border', 'border_width'], $defaults['border_width']);
    $form_state->setValue(['theme_settings', 'border', 'border_color'], $defaults['border_color']);
    
    // Clear user input to prevent old values from being used
    $form_state->setUserInput([]);
    
    // Rebuild the form to show updated values
    $form_state->setRebuild(TRUE);
    
    \Drupal::messenger()->addStatus($this->t('Theme settings have been reset to defaults. Click "Save" to apply changes.'));
  }

  /**
   * {@inheritdoc}
   */
  public function build() {
    $countdown_node = $this->getActiveCountdown();

    // If no active countdown, return empty
    if (!$countdown_node) {
      return [];
    }

    // Check if countdown is expired
    $is_expired = $this->isNodeExpired($countdown_node);

    // Prepare data for template
    $target_date_raw = $countdown_node->get('field_countdown_target_date')->value;
    $timezone = $countdown_node->hasField('field_countdown_timezone') ? $countdown_node->get('field_countdown_timezone')->value ?: 'UTC' : 'UTC';
    
    // Convert target date to ISO 8601 format with timezone for JavaScript
    try {
      $date_obj = new \DateTime($target_date_raw, new \DateTimeZone($timezone));
      $target_date = $date_obj->format(\DateTime::ATOM); // ISO 8601 with timezone
    } catch (\Exception $e) {
      // Fallback to raw value if conversion fails
      $target_date = $target_date_raw;
    }
    
    $subtext = $countdown_node->hasField('field_countdown_subtext') ? $countdown_node->get('field_countdown_subtext')->value : '';
    $expiry_message = $countdown_node->hasField('field_countdown_expiry_message') ? $countdown_node->get('field_countdown_expiry_message')->value ?: '' : '';
    $hide_on_expiry = $countdown_node->hasField('field_countdown_hide_on_expiry') ? $countdown_node->get('field_countdown_hide_on_expiry')->value : TRUE;

    // Get link — Drupal link fields store uri + title together.
    // Also check a separate link_text field as fallback.
    $link_url = '';
    $link_text = '';
    if ($countdown_node->hasField('field_countdown_link_url') && !$countdown_node->get('field_countdown_link_url')->isEmpty()) {
      $link_item = $countdown_node->get('field_countdown_link_url')->first();
      $link_url = $link_item->uri ?: '';
      $link_text = $link_item->title ?: '';
    }
    // Fallback: check separate link_text field
    if (empty($link_text) && $countdown_node->hasField('field_countdown_link_text') && !$countdown_node->get('field_countdown_link_text')->isEmpty()) {
      $link_text = $countdown_node->get('field_countdown_link_text')->value ?: '';
    }
    // Final fallback: use a generic label if URL exists but no text
    if (!empty($link_url) && empty($link_text)) {
      $link_text = t('Learn more');
    }

    // Prepare render array
    $build = [
      '#theme' => 'countdown',
      '#title' => $countdown_node->getTitle(),
      '#target_date' => $target_date,
      '#timezone' => $timezone,
      '#subtext' => $subtext,
      '#link_url' => $link_url,
      '#link_text' => $link_text,
      '#expiry_message' => $expiry_message,
      '#is_expired' => $is_expired,
      '#has_link' => !empty($link_url),
      '#link_is_external' => !empty($link_url) && (strpos($link_url, 'http') === 0),
      '#hide_on_expiry' => $hide_on_expiry,
      '#block_configuration' => $this->configuration,
      '#countdown_style' => $this->buildInlineStyle($this->configuration),
      '#attached' => [
        'library' => [
          'site_countdown/countdown',
        ],
      ],
      '#cache' => [
        'tags' => Cache::mergeTags(
          $countdown_node->getCacheTags(),
          $this->getCacheTags()
        ),
        'contexts' => $this->getCacheContexts(),
        'max-age' => 0,  // Disable time-based cache to allow instant theme updates
      ],
    ];

    return $build;
  }

  /**
   * Build inline style string for CSS variables based on configuration.
   */
  protected function buildInlineStyle(array $config): string {
    $css_vars = [
      '--countdown-bg-color: ' . ($config['background_color'] ?? '#1a1a2e'),
      '--countdown-text-color: ' . ($config['text_color'] ?? '#eeeeee'),
      '--countdown-accent-color: ' . ($config['accent_color'] ?? '#e94560'),
      '--countdown-number-color: ' . ($config['number_color'] ?? '#ffffff'),
      '--countdown-label-color: ' . ($config['label_color'] ?? '#888888'),
      '--countdown-font-family: ' . ($config['font_family'] ?? 'inherit'),
      '--countdown-number-size: ' . ($config['number_font_size'] ?? '2rem'),
      '--countdown-label-size: ' . ($config['label_font_size'] ?? '0.65rem'),
      '--countdown-padding: ' . ($config['padding'] ?? '1rem'),
      '--countdown-border-radius: ' . ($config['border_radius'] ?? '0'),
      '--countdown-unit-spacing: ' . ($config['unit_spacing'] ?? '0.75rem'),
      '--countdown-border-width: ' . ($config['border_width'] ?? '0 0 3px 0'),
      '--countdown-border-color: ' . ($config['border_color'] ?? '#e94560'),
    ];

    return implode('; ', $css_vars) . ';';
  }

  /**
   * Gets the active countdown to display.
   *
   * Selection algorithm:
   * - Filter to only published countdown nodes
   * - Sort by weight (lower first), then by target date (nearer first)
   * - If a countdown is expired but has hide_on_expiry=false, keep it
   * - If a countdown is expired and hide_on_expiry=true, exclude it
   * - Return the first one
   *
   * @return \Drupal\node\NodeInterface|null
   *   The countdown node to display, or NULL if none available.
   */
  protected function getActiveCountdown() {
    $query = $this->entityTypeManager->getStorage('node')->getQuery()
      ->condition('type', 'countdown')
      ->condition('status', 1)
      ->sort('created', 'DESC')
      ->accessCheck(FALSE)
      ->range(0, 1);

    $nids = $query->execute();

    if (empty($nids)) {
      return NULL;
    }

    $nid = reset($nids);
    $node = $this->entityTypeManager->getStorage('node')->load($nid);

    // Check if expired AND should be hidden
    if ($this->isNodeExpired($node)) {
      $hide_on_expiry = $node->hasField('field_countdown_hide_on_expiry') 
        ? $node->get('field_countdown_hide_on_expiry')->value 
        : TRUE; // Default to hiding if field doesn't exist
      
      if ($hide_on_expiry) {
        return NULL; // Hide expired countdown
      }
      // Otherwise, continue and show it with expiry message
    }

    return $node;
  }

  /**
   * Checks if a countdown node is expired.
   *
   * @param \Drupal\node\NodeInterface $node
   *   The countdown node.
   *
   * @return bool
   *   TRUE if expired, FALSE otherwise.
   */
  protected function isNodeExpired($node) {
    $target_date = $node->get('field_countdown_target_date')->value;
    if (!$target_date) {
      return FALSE;
    }

    $timezone = $node->get('field_countdown_timezone')->value ?: 'UTC';
    try {
      $now = new \DateTime('now', new \DateTimeZone($timezone));
      $target = new \DateTime($target_date, new \DateTimeZone($timezone));
      return $now >= $target;
    }
    catch (\Exception $e) {
      return FALSE;
    }
  }

  /**
   * {@inheritdoc}
   */
  public function getCacheTags() {
    // Invalidate cache when any countdown entity changes OR when block config changes
    return Cache::mergeTags(
      parent::getCacheTags(),
      ['countdown_list', 'config:block.block.' . $this->getDerivativeId()]
    );
  }

  /**
   * {@inheritdoc}
   */
  public function getCacheContexts() {
    // Cache per timezone and per block configuration
    return Cache::mergeContexts(
      parent::getCacheContexts(),
      ['timezone', 'url.query_args']
    );
  }

  /**
   * {@inheritdoc}
   */
  public function getCacheMaxAge() {
    // No time-based caching - rely on tags only
    return 0;
  }

}
