<?php

namespace Drupal\site_countdown\Form;

use Drupal\Core\Entity\EntityForm;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Messenger\MessengerInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Form handler for the Countdown add and edit forms.
 */
class CountdownForm extends EntityForm {

  /**
   * The messenger service.
   *
   * @var \Drupal\Core\Messenger\MessengerInterface
   */
  protected $messenger;

  /**
   * Constructs a CountdownForm object.
   *
   * @param \Drupal\Core\Messenger\MessengerInterface $messenger
   *   The messenger service.
   */
  public function __construct(MessengerInterface $messenger) {
    $this->messenger = $messenger;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('messenger')
    );
  }

  /**
   * {@inheritdoc}
   */
  public function form(array $form, FormStateInterface $form_state) {
    $form = parent::form($form, $form_state);

    /** @var \Drupal\site_countdown\Entity\CountdownInterface $countdown */
    $countdown = $this->entity;

    $form['#tree'] = TRUE;

    $form['label'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Title'),
      '#maxlength' => 255,
      '#default_value' => $countdown->label(),
      '#description' => $this->t('The main title displayed in the countdown timer.'),
      '#required' => TRUE,
    ];

    $form['id'] = [
      '#type' => 'machine_name',
      '#default_value' => $countdown->id(),
      '#machine_name' => [
        'exists' => '\Drupal\site_countdown\Entity\Countdown::load',
      ],
      '#disabled' => !$countdown->isNew(),
    ];

    $form['subtext'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Subtext'),
      '#maxlength' => 255,
      '#default_value' => $countdown->getSubtext(),
      '#description' => $this->t('Optional text displayed below the countdown. Example: "Black Friday Sale Starting Soon"'),
    ];

    // Date and time settings
    $form['datetime'] = [
      '#type' => 'fieldset',
      '#title' => $this->t('Date & Time Settings'),
      '#collapsible' => FALSE,
    ];

    // Get the current target date or use a default
    $default_date = '';
    $default_time = '';
    if ($target = $countdown->getTargetDate()) {
      try {
        $date_obj = new \DateTime($target, new \DateTimeZone($countdown->getTimezone()));
        $default_date = $date_obj->format('Y-m-d');
        $default_time = $date_obj->format('H:i:s');
      }
      catch (\Exception $e) {
        // Use empty defaults
      }
    }

    $form['datetime']['target_date'] = [
      '#type' => 'date',
      '#title' => $this->t('Target Date'),
      '#default_value' => $default_date,
      '#required' => TRUE,
    ];

    $form['datetime']['target_time'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Target Time'),
      '#default_value' => $default_time,
      '#description' => $this->t('Time in 24-hour format (HH:MM:SS). Example: 23:59:59'),
      '#required' => TRUE,
      '#size' => 10,
    ];

    // Get list of timezones
    $timezones = \DateTimeZone::listIdentifiers();
    $timezone_options = array_combine($timezones, $timezones);

    $form['datetime']['timezone'] = [
      '#type' => 'select',
      '#title' => $this->t('Timezone'),
      '#options' => $timezone_options,
      '#default_value' => $countdown->getTimezone() ?: date_default_timezone_get(),
      '#description' => $this->t('The timezone for the countdown.'),
      '#required' => TRUE,
    ];

    // Link settings
    $form['link'] = [
      '#type' => 'fieldset',
      '#title' => $this->t('Link Settings'),
      '#collapsible' => FALSE,
    ];

    $form['link']['link_url'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Link URL'),
      '#maxlength' => 2048,
      '#default_value' => $countdown->getLinkUrl(),
      '#description' => $this->t('Optional link URL. Use internal paths like /node/1 or external URLs like https://example.com'),
    ];

    $form['link']['link_text'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Link Text'),
      '#maxlength' => 255,
      '#default_value' => $countdown->getLinkText(),
      '#description' => $this->t('Text for the link. If empty, the countdown title will be used.'),
      '#states' => [
        'visible' => [
          ':input[name="link[link_url]"]' => ['filled' => TRUE],
        ],
      ],
    ];

    // Expiry settings
    $form['expiry'] = [
      '#type' => 'fieldset',
      '#title' => $this->t('Expiry Settings'),
      '#collapsible' => FALSE,
    ];

    $form['expiry']['hide_on_expiry'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Hide countdown when expired'),
      '#default_value' => $countdown->shouldHideOnExpiry(),
      '#description' => $this->t('If checked, the countdown will be hidden after expiry. Otherwise, it will show the expiry message.'),
    ];

    $form['expiry']['expiry_message'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Expiry Message'),
      '#maxlength' => 255,
      '#default_value' => $countdown->getExpiryMessage(),
      '#description' => $this->t('Message to display when countdown expires. Example: "Event has started!" or "Sale is now live!"'),
      '#states' => [
        'visible' => [
          ':input[name="expiry[hide_on_expiry]"]' => ['checked' => FALSE],
        ],
      ],
    ];

    // Display settings
    $form['display'] = [
      '#type' => 'fieldset',
      '#title' => $this->t('Display Settings'),
      '#collapsible' => FALSE,
    ];

    $form['display']['status'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Active'),
      '#default_value' => $countdown->status(),
      '#description' => $this->t('Only active countdowns are displayed on the site.'),
    ];

    $form['display']['weight'] = [
      '#type' => 'number',
      '#title' => $this->t('Weight'),
      '#default_value' => $countdown->getWeight(),
      '#description' => $this->t('When multiple active countdowns exist, the one with the lowest weight (or nearest expiry if weights are equal) will be displayed.'),
    ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function validateForm(array &$form, FormStateInterface $form_state) {
    parent::validateForm($form, $form_state);

    // Validate time format
    $time = $form_state->getValue(['datetime', 'target_time']);
    if (!preg_match('/^([0-1][0-9]|2[0-3]):([0-5][0-9]):([0-5][0-9])$/', $time)) {
      $form_state->setErrorByName('datetime][target_time', $this->t('Time must be in HH:MM:SS format (24-hour).'));
    }

    // Validate that the date is parseable
    $date = $form_state->getValue(['datetime', 'target_date']);
    $timezone = $form_state->getValue(['datetime', 'timezone']);

    try {
      $datetime_string = $date . ' ' . $time;
      new \DateTime($datetime_string, new \DateTimeZone($timezone));
    }
    catch (\Exception $e) {
      $form_state->setErrorByName('datetime][target_date', $this->t('Invalid date or time provided.'));
    }

    // Warn if the date is in the past (but don't prevent saving)
    try {
      $target = new \DateTime($date . ' ' . $time, new \DateTimeZone($timezone));
      $now = new \DateTime('now', new \DateTimeZone($timezone));
      if ($target < $now) {
        $this->messenger->addWarning($this->t('The target date is in the past. This countdown will appear as expired.'));
      }
    }
    catch (\Exception $e) {
      // Already handled above
    }
  }

  /**
   * {@inheritdoc}
   */
  public function save(array $form, FormStateInterface $form_state) {
    /** @var \Drupal\site_countdown\Entity\CountdownInterface $countdown */
    $countdown = $this->entity;

    // Combine date and time into ISO 8601 format
    $date = $form_state->getValue(['datetime', 'target_date']);
    $time = $form_state->getValue(['datetime', 'target_time']);
    $timezone = $form_state->getValue(['datetime', 'timezone']);

    try {
      $datetime = new \DateTime($date . ' ' . $time, new \DateTimeZone($timezone));
      $countdown->setTargetDate($datetime->format('c'));
      $countdown->setTimezone($timezone);
    }
    catch (\Exception $e) {
      $this->messenger->addError($this->t('Error saving date and time.'));
      return;
    }

    // Set other values
    $countdown->setSubtext($form_state->getValue('subtext'));
    $countdown->setLinkUrl($form_state->getValue(['link', 'link_url']));
    $countdown->setLinkText($form_state->getValue(['link', 'link_text']));
    $countdown->setExpiryMessage($form_state->getValue(['expiry', 'expiry_message']));
    $countdown->setHideOnExpiry($form_state->getValue(['expiry', 'hide_on_expiry']));
    $countdown->setWeight($form_state->getValue(['display', 'weight']));

    $status = $countdown->save();

    $edit_link = $countdown->toLink($this->t('Edit'), 'edit-form')->toString();

    if ($status == SAVED_UPDATED) {
      $this->messenger->addStatus($this->t('Countdown %label has been updated.', ['%label' => $countdown->label()]));
      $this->logger('site_countdown')->notice('Countdown %label has been updated.', ['%label' => $countdown->label(), 'link' => $edit_link]);
    }
    else {
      $this->messenger->addStatus($this->t('Countdown %label has been added.', ['%label' => $countdown->label()]));
      $this->logger('site_countdown')->notice('Countdown %label has been added.', ['%label' => $countdown->label(), 'link' => $edit_link]);
    }

    $form_state->setRedirectUrl($countdown->toUrl('collection'));
  }

}
