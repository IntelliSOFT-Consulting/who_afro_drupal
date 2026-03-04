<?php

namespace Drupal\fun_time\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

class FunTimeSettingsForm extends ConfigFormBase {

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames() {
    return ['fun_time.settings'];
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'fun_time_settings_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    $config = $this->config('fun_time.settings');

    $form['title'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Title'),
      '#default_value' => $config->get('title'),
      '#required' => TRUE,
    ];

    $form['admin_description'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Admin Description'),
      '#default_value' => $config->get('admin_description'),
      '#required' => TRUE,
    ];

    return parent::buildForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    $this->config('fun_time.settings')
      ->set('title', $form_state->getValue('title'))
      ->set('admin_description', $form_state->getValue('admin_description'))
      ->save();

    parent::submitForm($form, $form_state);
  }
}