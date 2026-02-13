<?php

namespace Drupal\site_countdown\Entity;

use Drupal\Core\Config\Entity\ConfigEntityBase;

/**
 * Defines the Countdown entity.
 *
 * Configuration entities are ideal for this use case because:
 * - Countdowns are site-wide configuration items, not content
 * - We expect a small number of countdowns (typically just one active)
 * - They need to be exportable via Configuration Management (drush cex)
 * - They don't require revisioning or translation complexity
 * - Performance is better than content entities for this simple use case
 *
 * @ConfigEntityType(
 *   id = "countdown",
 *   label = @Translation("Countdown"),
 *   label_collection = @Translation("Countdowns"),
 *   label_singular = @Translation("countdown"),
 *   label_plural = @Translation("countdowns"),
 *   label_count = @PluralTranslation(
 *     singular = "@count countdown",
 *     plural = "@count countdowns",
 *   ),
 *   handlers = {
 *     "list_builder" = "Drupal\site_countdown\CountdownListBuilder",
 *     "form" = {
 *       "add" = "Drupal\site_countdown\Form\CountdownForm",
 *       "edit" = "Drupal\site_countdown\Form\CountdownForm",
 *       "delete" = "Drupal\site_countdown\Form\CountdownDeleteForm",
 *     },
 *   },
 *   config_prefix = "countdown",
 *   admin_permission = "administer countdowns",
 *   entity_keys = {
 *     "id" = "id",
 *     "label" = "label",
 *     "uuid" = "uuid",
 *     "status" = "status",
 *     "weight" = "weight",
 *   },
 *   links = {
 *     "collection" = "/admin/structure/countdown",
 *     "add-form" = "/admin/structure/countdown/add",
 *     "edit-form" = "/admin/structure/countdown/{countdown}/edit",
 *     "delete-form" = "/admin/structure/countdown/{countdown}/delete",
 *   },
 *   config_export = {
 *     "id",
 *     "label",
 *     "status",
 *     "subtext",
 *     "target_date",
 *     "timezone",
 *     "link_url",
 *     "link_text",
 *     "expiry_message",
 *     "hide_on_expiry",
 *     "weight",
 *   }
 * )
 */
class Countdown extends ConfigEntityBase implements CountdownInterface {

  /**
   * The countdown ID.
   *
   * @var string
   */
  protected $id;

  /**
   * The countdown label (title).
   *
   * @var string
   */
  protected $label;

  /**
   * The countdown subtext.
   *
   * @var string
   */
  protected $subtext;

  /**
   * The target date in ISO 8601 format.
   *
   * @var string
   */
  protected $target_date;

  /**
   * The timezone identifier.
   *
   * @var string
   */
  protected $timezone;

  /**
   * The link URL (internal or external).
   *
   * @var string
   */
  protected $link_url;

  /**
   * The link text.
   *
   * @var string
   */
  protected $link_text;

  /**
   * The message to display when countdown expires.
   *
   * @var string
   */
  protected $expiry_message;

  /**
   * Whether to hide the countdown when it expires.
   *
   * @var bool
   */
  protected $hide_on_expiry = FALSE;

  /**
   * The weight for ordering multiple countdowns.
   *
   * @var int
   */
  protected $weight = 0;

  /**
   * {@inheritdoc}
   */
  public function getSubtext() {
    return $this->subtext ?? '';
  }

  /**
   * {@inheritdoc}
   */
  public function setSubtext($subtext) {
    $this->subtext = $subtext;
    return $this;
  }

  /**
   * {@inheritdoc}
   */
  public function getTargetDate() {
    return $this->target_date;
  }

  /**
   * {@inheritdoc}
   */
  public function setTargetDate($date) {
    $this->target_date = $date;
    return $this;
  }

  /**
   * {@inheritdoc}
   */
  public function getTimezone() {
    return $this->timezone ?? date_default_timezone_get();
  }

  /**
   * {@inheritdoc}
   */
  public function setTimezone($timezone) {
    $this->timezone = $timezone;
    return $this;
  }

  /**
   * {@inheritdoc}
   */
  public function getLinkUrl() {
    return $this->link_url ?? '';
  }

  /**
   * {@inheritdoc}
   */
  public function setLinkUrl($url) {
    $this->link_url = $url;
    return $this;
  }

  /**
   * {@inheritdoc}
   */
  public function getLinkText() {
    return $this->link_text ?? '';
  }

  /**
   * {@inheritdoc}
   */
  public function setLinkText($text) {
    $this->link_text = $text;
    return $this;
  }

  /**
   * {@inheritdoc}
   */
  public function getExpiryMessage() {
    return $this->expiry_message ?? '';
  }

  /**
   * {@inheritdoc}
   */
  public function setExpiryMessage($message) {
    $this->expiry_message = $message;
    return $this;
  }

  /**
   * {@inheritdoc}
   */
  public function shouldHideOnExpiry() {
    return (bool) $this->hide_on_expiry;
  }

  /**
   * {@inheritdoc}
   */
  public function setHideOnExpiry($hide) {
    $this->hide_on_expiry = (bool) $hide;
    return $this;
  }

  /**
   * {@inheritdoc}
   */
  public function getWeight() {
    return (int) $this->weight;
  }

  /**
   * {@inheritdoc}
   */
  public function setWeight($weight) {
    $this->weight = (int) $weight;
    return $this;
  }

  /**
   * {@inheritdoc}
   */
  public function isExpired() {
    if (empty($this->target_date)) {
      return TRUE;
    }

    try {
      $target = new \DateTime($this->target_date, new \DateTimeZone($this->getTimezone()));
      $now = new \DateTime('now', new \DateTimeZone($this->getTimezone()));
      return $now >= $target;
    }
    catch (\Exception $e) {
      // If we can't parse the date, consider it expired
      return TRUE;
    }
  }

}
