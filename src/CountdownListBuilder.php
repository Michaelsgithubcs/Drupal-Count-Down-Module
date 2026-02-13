<?php

namespace Drupal\site_countdown;

use Drupal\Core\Config\Entity\ConfigEntityListBuilder;
use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Datetime\DateFormatterInterface;
use Drupal\Core\Entity\EntityStorageInterface;
use Drupal\Core\Entity\EntityTypeInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides a listing of Countdown entities.
 */
class CountdownListBuilder extends ConfigEntityListBuilder {

  /**
   * The date formatter service.
   *
   * @var \Drupal\Core\Datetime\DateFormatterInterface
   */
  protected $dateFormatter;

  /**
   * Constructs a new CountdownListBuilder object.
   *
   * @param \Drupal\Core\Entity\EntityTypeInterface $entity_type
   *   The entity type definition.
   * @param \Drupal\Core\Entity\EntityStorageInterface $storage
   *   The entity storage class.
   * @param \Drupal\Core\Datetime\DateFormatterInterface $date_formatter
   *   The date formatter service.
   */
  public function __construct(EntityTypeInterface $entity_type, EntityStorageInterface $storage, DateFormatterInterface $date_formatter) {
    parent::__construct($entity_type, $storage);
    $this->dateFormatter = $date_formatter;
  }

  /**
   * {@inheritdoc}
   */
  public static function createInstance(ContainerInterface $container, EntityTypeInterface $entity_type) {
    return new static(
      $entity_type,
      $container->get('entity_type.manager')->getStorage($entity_type->id()),
      $container->get('date.formatter')
    );
  }

  /**
   * {@inheritdoc}
   */
  public function buildHeader() {
    $header['label'] = $this->t('Title');
    $header['target_date'] = $this->t('Target Date');
    $header['status_info'] = $this->t('Status');
    $header['weight'] = $this->t('Weight');
    return $header + parent::buildHeader();
  }

  /**
   * {@inheritdoc}
   */
  public function buildRow(EntityInterface $entity) {
    /** @var \Drupal\site_countdown\Entity\CountdownInterface $entity */
    $row['label'] = $entity->label();

    // Format the target date
    if ($target_date = $entity->getTargetDate()) {
      try {
        $date = new \DateTime($target_date, new \DateTimeZone($entity->getTimezone()));
        $row['target_date'] = $date->format('M j, Y g:i A T');
      }
      catch (\Exception $e) {
        $row['target_date'] = $this->t('Invalid date');
      }
    }
    else {
      $row['target_date'] = $this->t('Not set');
    }

    // Display status with helpful indicators
    $status_parts = [];
    if ($entity->status()) {
      $status_parts[] = '✓ Active';
    }
    else {
      $status_parts[] = '✗ Disabled';
    }

    if ($entity->isExpired()) {
      $status_parts[] = '⏱ Expired';
    }
    else {
      $status_parts[] = '⏳ Running';
    }

    $row['status_info'] = implode(' | ', $status_parts);
    $row['weight'] = $entity->getWeight();

    return $row + parent::buildRow($entity);
  }

  /**
   * {@inheritdoc}
   */
  public function getDefaultOperations(EntityInterface $entity) {
    $operations = parent::getDefaultOperations($entity);

    // Add a helpful note about status
    $operations['edit']['title'] = $this->t('Edit');

    return $operations;
  }

}
