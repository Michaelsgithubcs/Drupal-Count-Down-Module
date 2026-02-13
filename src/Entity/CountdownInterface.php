<?php

namespace Drupal\site_countdown\Entity;

use Drupal\Core\Config\Entity\ConfigEntityInterface;

/**
 * Provides an interface for defining Countdown entities.
 *
 * @ingroup site_countdown
 */
interface CountdownInterface extends ConfigEntityInterface {

  /**
   * Gets the countdown subtext.
   *
   * @return string
   *   The countdown subtext.
   */
  public function getSubtext();

  /**
   * Sets the countdown subtext.
   *
   * @param string $subtext
   *   The countdown subtext.
   *
   * @return $this
   */
  public function setSubtext($subtext);

  /**
   * Gets the target date.
   *
   * @return string
   *   The target date in ISO 8601 format.
   */
  public function getTargetDate();

  /**
   * Sets the target date.
   *
   * @param string $date
   *   The target date in ISO 8601 format.
   *
   * @return $this
   */
  public function setTargetDate($date);

  /**
   * Gets the timezone.
   *
   * @return string
   *   The timezone identifier.
   */
  public function getTimezone();

  /**
   * Sets the timezone.
   *
   * @param string $timezone
   *   The timezone identifier.
   *
   * @return $this
   */
  public function setTimezone($timezone);

  /**
   * Gets the link URL.
   *
   * @return string
   *   The link URL.
   */
  public function getLinkUrl();

  /**
   * Sets the link URL.
   *
   * @param string $url
   *   The link URL.
   *
   * @return $this
   */
  public function setLinkUrl($url);

  /**
   * Gets the link text.
   *
   * @return string
   *   The link text.
   */
  public function getLinkText();

  /**
   * Sets the link text.
   *
   * @param string $text
   *   The link text.
   *
   * @return $this
   */
  public function setLinkText($text);

  /**
   * Gets the expiry message.
   *
   * @return string
   *   The expiry message.
   */
  public function getExpiryMessage();

  /**
   * Sets the expiry message.
   *
   * @param string $message
   *   The expiry message.
   *
   * @return $this
   */
  public function setExpiryMessage($message);

  /**
   * Checks if the countdown should hide on expiry.
   *
   * @return bool
   *   TRUE if the countdown should hide on expiry.
   */
  public function shouldHideOnExpiry();

  /**
   * Sets whether to hide on expiry.
   *
   * @param bool $hide
   *   TRUE to hide on expiry.
   *
   * @return $this
   */
  public function setHideOnExpiry($hide);

  /**
   * Gets the weight for ordering.
   *
   * @return int
   *   The weight.
   */
  public function getWeight();

  /**
   * Sets the weight for ordering.
   *
   * @param int $weight
   *   The weight.
   *
   * @return $this
   */
  public function setWeight($weight);

  /**
   * Checks if the countdown has expired.
   *
   * @return bool
   *   TRUE if the countdown has expired.
   */
  public function isExpired();

}
